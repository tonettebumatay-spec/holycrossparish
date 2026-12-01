<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\BookingRequirement;
use App\Models\User;
use App\Mail\CertificateCompletedMail;
use App\Mail\CertificateCancelledMail; // ✅ Bago
use App\Notifications\NewCertificateRequestNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Events\NewAdminNotification; // ✅ DINAGDAG PARA SA REAL-TIME NOTIFICATION

class CertificateController extends Controller
{
    public function index()
    {
        $activeCertificates = Certificate::query()
            ->where('status', 'pending')
            ->orderByDesc('request_date')
            ->orderByDesc('id')
            ->get();

        $archivedCertificates = Certificate::query()
            ->whereIn('status', ['completed', 'cancelled'])
            ->orderByDesc('request_date')
            ->orderByDesc('id')
            ->get();

        $stats = [
            'total'     => Certificate::count(),
            'pending'   => Certificate::where('status', 'pending')->count(),
            'completed' => Certificate::where('status', 'completed')->count(),
            'cancelled' => Certificate::where('status', 'cancelled')->count(),
        ];

        return view('certificates.index', compact(
            'activeCertificates',
            'archivedCertificates',
            'stats'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'        => 'required|string|max:255',
            'certificate_type' => 'required|in:Baptismal,Communion,Confirmation,Wedding',
            'request_date'     => 'required|date',
        ]);

        $validated['status'] = 'pending';

        $certificate = Certificate::create($validated);

        // 👇 ✅ DINAGDAG: NOTIFICATION PARA SA ADMIN (WEB REQUEST) 👇
        try {
            $admins = User::where('is_admin', true)->get();
            foreach ($admins as $admin) {
                $admin->notify(new NewCertificateRequestNotification($certificate, 'web'));
            }
        } catch (\Exception $e) {
            Log::error('Certificate Notification Error (Web): ' . $e->getMessage());
        }

        event(new NewAdminNotification(
            'Bagong Certificate Request! 📜',
            "Si {$validated['full_name']} ay nag-request ng {$validated['certificate_type']}.",
            route('certificates.index')
        ));

        return redirect()->route('certificates.index')->with('success', 'Certificate request submitted successfully!');
    }

    public function apiStore(Request $request)
    {
        try {
            Log::info('API_CERTIFICATE_REQUEST', $request->all());

            $validator = Validator::make($request->all(), [
                'user_name'        => 'required|string|max:255',
                'service_type'     => 'required|string',
                'contact_number'   => 'required|string|max:20',
                'details'          => 'nullable|string',
                'appointment_date' => 'nullable|date',
                'time'             => 'nullable|string|max:20',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $user = $request->user();
            $userName = $request->input('user_name');
            $contactNumber = $request->input('contact_number');
            $details = $request->input('details') ?: '';
            $serviceType = $request->input('service_type');
            $appointmentDate = $request->input('appointment_date');
            $appointmentTime = $request->input('time');

            $certificateType = match (strtolower($serviceType)) {
                'baptism'      => 'Baptismal',
                'communion'    => 'Communion',
                'confirmation' => 'Confirmation',
                'wedding'      => 'Wedding',
                default        => ucfirst($serviceType),
            };

            $record = Certificate::create([
                'full_name'        => $userName,
                'certificate_type' => $certificateType,
                'contact_number'   => $contactNumber,
                'appointment_date' => $appointmentDate,
                'appointment_time' => $appointmentTime,
                'details'          => $details,
                'request_date'     => now()->toDateString(),
                'status'           => 'pending',
                'user_id'          => $user?->id,
                'email'            => $user?->email,
            ]);

            Log::info('API_CERTIFICATE_CREATED', [
                'certificate_id' => $record->id,
                'type'           => $certificateType,
            ]);

            // 👇 ✅ DINAGDAG: NOTIFICATION PARA SA ADMIN (ANDROID APP REQUEST) 👇
            try {
                $admins = User::where('is_admin', true)->get();
                foreach ($admins as $admin) {
                    $admin->notify(new NewCertificateRequestNotification($record, 'app'));
                }
            } catch (\Exception $e) {
                Log::error('Certificate Notification Error (App): ' . $e->getMessage());
            }

            event(new NewAdminNotification(
                'Bagong Certificate Request (App)! 📱',
                "Si {$userName} ay nag-request ng {$certificateType}.",
                route('certificates.index')
            ));

            return response()->json([
                'success' => true,
                'message' => ucfirst($serviceType) . ' certificate request submitted successfully! The admin will process your request.',
                'certificate' => $record,
            ], 201);

        } catch (\Exception $e) {
            Log::error('API_CERTIFICATE_ERROR', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function complete($id)
    {
        try {
            $certificate = Certificate::findOrFail($id);
            $certificate->update(['status' => 'completed']);

            $sacramentKey = strtolower($certificate->certificate_type);
            if ($sacramentKey == 'baptismal') $sacramentKey = 'baptism';

            $requirements = BookingRequirement::where('sacrament_type', $sacramentKey)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            if (!empty($certificate->email)) {
                Mail::to($certificate->email)->send(new CertificateCompletedMail($certificate, $requirements));
            }

            return redirect()->route('certificates.index')
                ->with('success', 'Certificate marked as completed and email sent to ' . ($certificate->email ?? 'user') . '.');

        } catch (\Exception $e) {
            Log::error('CERTIFICATE_COMPLETE_ERROR: ' . $e->getMessage());
            return redirect()->route('certificates.index')
                ->with('error', 'Certificate marked as completed, but email failed to send.');
        }
    }

    /**
     * ✅ BAGO: Cancel with Reason and Email
     */
    public function cancel(Request $request, $id)
    {
        try {
            $certificate = Certificate::findOrFail($id);
            
            // Kunin ang reason mula sa form
            $reason = $request->input('cancellation_reason', 'No reason provided');
            
            // I-update ang status at idagdag ang reason sa details
            $certificate->update([
                'status' => 'cancelled',
                'details' => trim($certificate->details . "\n\n[Admin Cancellation Reason]: " . $reason)
            ]);

            // Mag-send ng Email
            if (!empty($certificate->email)) {
                Mail::to($certificate->email)->send(new CertificateCancelledMail($certificate, $reason));
            }

            return redirect()->route('certificates.index')
                ->with('success', 'Certificate cancelled and email sent to ' . ($certificate->email ?? 'user') . '.');

        } catch (\Exception $e) {
            Log::error('CERTIFICATE_CANCEL_ERROR: ' . $e->getMessage());
            return redirect()->route('certificates.index')
                ->with('error', 'Failed to cancel: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $certificate = Certificate::findOrFail($id);
            $certificate->delete();

            return redirect()->route('certificates.index')
                ->with('success', 'Certificate deleted successfully.');

        } catch (\Exception $e) {
            Log::error('CERTIFICATE_DELETE_ERROR', [
                'id'      => $id,
                'message' => $e->getMessage(),
            ]);

            return redirect()->route('certificates.index')
                ->with('error', 'Failed to delete certificate: ' . $e->getMessage());
        }
    }
}