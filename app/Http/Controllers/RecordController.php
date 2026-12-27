<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Baptism;
use App\Models\Communion;
use App\Models\Confirmation;
use App\Models\Wedding;
use App\Models\Funeral;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Schema;

class RecordController extends Controller
{
    /**
     * Display the list of record categories (Books) or dynamic listings.
     */
    public function index(Request $request)
    {
        $category = $request->query('category');
        $book_number = $request->query('book_number');
        $pageNumber = (int) $request->query('page', 1);

        if ($category && $book_number !== null) {
            $title = strtoupper($category) . ' BOOK ' . $book_number;
            $records = collect(); 

            switch (strtolower($category)) {
                case 'baptism':
                    $records = Baptism::where('book_number', $book_number)
                        ->orderBy('page_number', 'asc')
                        ->orderBy('line_number', 'asc')
                        ->orderBy('id', 'asc')
                        ->get();
                    break;
                case 'communion':
                    $records = Communion::where('book_number', $book_number)
                        ->orderBy('page_number', 'asc')
                        ->orderBy('line_number', 'asc')
                        ->orderBy('id', 'asc')
                        ->get();
                    break;
                case 'confirmation':
                    $records = Confirmation::where('book_number', $book_number)
                        ->orderBy('page_number', 'asc')
                        ->orderBy('line_number', 'asc')
                        ->orderBy('id', 'asc')
                        ->get();
                    break;
                case 'wedding':
                    $records = Wedding::where('book_number', $book_number)
                        ->orderBy('page_number', 'asc')
                        ->orderBy('line_number', 'asc')
                        ->orderBy('id', 'asc')
                        ->get();
                    break;
                case 'funeral':
                    $records = Funeral::where('book_number', $book_number)
                        ->orderBy('page_number', 'asc')
                        ->orderBy('line_number', 'asc')
                        ->orderBy('id', 'asc')
                        ->get();
                    break;
            }

            $viewName = 'records.' . strtolower($category) . '_details';

            if (!view()->exists($viewName)) {
                abort(404, "The layout configuration [{$viewName}.blade.php] for this registry was not found.");
            }

            $totalPages = 200;

            return view($viewName, [
                'category' => $category,
                'bookNumber' => $book_number,
                'title' => $title,
                'records' => $records, 
                'pageNumber' => $pageNumber,
                'totalPages' => $totalPages,
            ]);
        }

        if ($category) {
            $title = strtoupper($category) . " BOOK";
            $volumes = range(1, 24);
            return view('records.volumes', compact('volumes', 'category', 'title'));
        }

        $books = [
            ['title' => 'BAPTISM', 'category' => 'baptism', 'file' => 'baprec.png'],
            ['title' => 'COMMUNION', 'category' => 'communion', 'file' => 'comrec.png'],
            ['title' => 'CONFIRMATION', 'category' => 'confirmation', 'file' => 'conrec.png'],
            ['title' => 'WEDDING', 'category' => 'wedding', 'file' => 'wedrec.png'],
            ['title' => 'FUNERAL', 'category' => 'funeral', 'file' => 'funrec.png'],
        ];

        return view('records.index', compact('books'));
    }

    /**
     * Search records by name across one or all sacrament tables.
     * Optional ?category=baptism limits the search to a specific sacrament.
     */
    public function search(Request $request)
    {
        $query = trim((string) $request->input('q'));
        $category = $request->input('category');

        $results = collect();

        if ($query === '') {
            return view('records.search_results', [
                'query' => '',
                'category' => $category,
                'results' => $results,
            ]);
        }

        $normalized = strtolower(trim((string) $category));
        $allowedCategories = ['baptism', 'communion', 'confirmation', 'wedding', 'funeral'];

        $searchIn = function ($modelClass, $type, $nameFields) use ($query) {
            $q = $modelClass::query();
            $q->where(function ($w) use ($query, $nameFields) {
                foreach ($nameFields as $field) {
                    $w->orWhere($field, 'LIKE', "%{$query}%");
                }
            });
            return $q->orderBy('book_number', 'asc')
                ->orderBy('page_number', 'asc')
                ->orderBy('line_number', 'asc')
                ->orderBy('id', 'asc')
                ->limit(50)->get()->map(function ($item) use ($type) {
                $name = match (strtolower($type)) {
                    'baptism', 'communion', 'confirmation' =>
                        trim(($item->first_name ?? '') . ' ' . ($item->middle_name ?? '') . ' ' . ($item->last_name ?? '')) ?: 'N/A',
                    'wedding' =>
                        trim(($item->groom_name ?? '') . ' & ' . ($item->bride_name ?? '')) ?: 'N/A',
                    'funeral' =>
                        $item->deceased_name ?? 'N/A',
                    default => 'N/A',
                };

                return [
                    'id'            => $item->id,
                    'type'          => ucfirst($type),
                    'category_slug' => strtolower($type),
                    'name'          => $name,
                    'book_number'   => $item->book_number ?? null,
                    'page_number'   => $item->page_number ?? null,
                    'line_number'   => $item->line_number ?? null,
                ];
            });
        };

        if ($normalized && in_array($normalized, $allowedCategories)) {
            $results = match ($normalized) {
                'baptism' => $searchIn(Baptism::class, 'baptism', [
                    'first_name', 'middle_name', 'last_name', 'father_name', 'mother_name', 'mother_maiden_name',
                ]),
                'communion' => $searchIn(Communion::class, 'communion', [
                    'first_name', 'last_name',
                ]),
                'confirmation' => $searchIn(Confirmation::class, 'confirmation', [
                    'first_name', 'middle_name', 'last_name', 'father_name', 'mother_name',
                ]),
                'wedding' => $searchIn(Wedding::class, 'wedding', [
                    'groom_name', 'bride_name', 'groom_parents', 'bride_parents',
                ]),
                'funeral' => $searchIn(Funeral::class, 'funeral', [
                    'deceased_name', 'spouse_name',
                ]),
            };
        } else {
            $results = collect()
                ->merge($searchIn(Baptism::class, 'baptism', [
                    'first_name', 'middle_name', 'last_name', 'father_name', 'mother_name', 'mother_maiden_name',
                ]))
                ->merge($searchIn(Communion::class, 'communion', [
                    'first_name', 'last_name',
                ]))
                ->merge($searchIn(Confirmation::class, 'confirmation', [
                    'first_name', 'middle_name', 'last_name', 'father_name', 'mother_name',
                ]))
                ->merge($searchIn(Wedding::class, 'wedding', [
                    'groom_name', 'bride_name',
                ]))
                ->merge($searchIn(Funeral::class, 'funeral', [
                    'deceased_name', 'spouse_name',
                ]));
        }

        return view('records.search_results', [
            'query'    => $query,
            'category' => $normalized ?: null,
            'results'  => $results,
        ]);
    }

    public function create(Request $request)
    {
        $category = $request->query('category', 'Baptism');
        $book_number = $request->query('book_number', 1);

        return view('records.create', compact('category', 'book_number'));
    }

    public function showBaptism($id) { return view('records.baptism_certificate', ['record' => Baptism::findOrFail($id)]); }
    public function showCommunion($id) { return view('records.communion_certificate', ['record' => Communion::findOrFail($id)]); }
    public function showConfirmation($id) { return view('records.confirmation_certificate', ['record' => Confirmation::findOrFail($id)]); }
    public function showWedding($id) { return view('records.wedding_certificate', ['record' => Wedding::findOrFail($id)]); }
    public function showFuneral($id) { return view('records.funeral_certificate', ['record' => Funeral::findOrFail($id)]); }

    public function verify($type, $id)
    {
        try {
            $model = $this->resolveModel($type);
            $record = $model->findOrFail($id);

            $name = match (strtolower($type)) {
                'baptism', 'communion', 'confirmation' =>
                    trim(($record->first_name ?? '') . ' ' . ($record->middle_name ?? '') . ' ' . ($record->last_name ?? '')) ?: 'N/A',
                'wedding' =>
                    trim(($record->groom_name ?? '') . ' & ' . ($record->bride_name ?? '')) ?: 'N/A',
                'funeral' =>
                    $record->deceased_name ?? 'N/A',
                default => 'N/A',
            };

            $issuedAt = $record->updated_at ?? $record->created_at ?? now();

            return view('records.verify', [
                'type'        => ucfirst(strtolower($type)),
                'name'        => $name,
                'bookNumber'  => $record->book_number  ?? null,
                'pageNumber'  => $record->page_number  ?? null,
                'lineNumber'  => $record->line_number  ?? null,
                'issuedAt'    => $issuedAt,
                'verifiedAt'  => now(),
            ]);

        } catch (\Exception $e) {
            return view('records.verify', [
                'type'        => null,
                'name'        => null,
                'bookNumber'  => null,
                'pageNumber'  => null,
                'lineNumber'  => null,
                'issuedAt'    => null,
                'verifiedAt'  => now(),
                'notFound'    => true,
            ]);
        }
    }

    public function show($id, Request $request)
    {
        $category = $request->query('category', 'baptism');
        $model = $this->resolveModel($category);
        $record = $model->findOrFail($id);
        return view('records.show', compact('record', 'category'));
    }

    /**
     * Show the form for editing the specified record.
     * Route: /records/{category}/{id}/edit
     */
    public function edit($category, $id, Request $request)
    {
        $book_number = $request->query('book_number', 1);
        $record = $this->resolveModel($category)->findOrFail($id);
        
        return view('records.edit', compact('record', 'category', 'book_number'));
    }

    public function update(Request $request, $id)
    {
        $category = strtolower($request->category ?? '');
        $request->validate(['category' => 'required|string', 'book_number' => 'required|integer']);
        
        $record = $this->resolveModel($category)->findOrFail($id);

        // ✅ BAGO: Parse YYYY/MM/DD date inputs (Baptism) to Y-m-d for DB
        if ($category === 'baptism') {
            foreach (['baptism_date', 'birth_date'] as $dateField) {
                if ($request->filled($dateField)) {
                    try {
                        $request->merge([
                            $dateField => \Carbon\Carbon::createFromFormat('Y/m/d', $request->$dateField)->format('Y-m-d'),
                        ]);
                    } catch (\Exception $e) {
                        try {
                            $request->merge([
                                $dateField => \Carbon\Carbon::parse($request->$dateField)->format('Y-m-d'),
                            ]);
                        } catch (\Exception $e2) {}
                    }
                }
            }
        }

        // Handle splits/merges
        if ($category === 'baptism') {
            $candidateName = trim((string) $request->input('candidate_name'));
            $parts = preg_split('/\s+/', $candidateName);
            $firstName = $parts[0] ?? null;
            $middleName = null;
            $lastName = null;
            if (count($parts) === 1) {
                $firstName = $parts[0];
            } elseif (count($parts) === 2) {
                $firstName = $parts[0];
                $lastName = $parts[1];
            } else {
                $firstName = $parts[0];
                $lastName = $parts[count($parts) - 1];
                $middleName = implode(' ', array_slice($parts, 1, count($parts) - 2));
            }

            $godfather = trim((string) $request->input('godfather'));
            $godfatherRes = trim((string) $request->input('godfather_residence'));
            if ($godfatherRes !== '') {
                $godfather = trim($godfather . ($godfather !== '' ? ' — ' : '') . $godfatherRes);
            }
            $godmother = trim((string) $request->input('godmother'));
            $godmotherRes = trim((string) $request->input('godmother_residence'));
            if ($godmotherRes !== '') {
                $godmother = trim($godmother . ($godmother !== '' ? ' — ' : '') . $godmotherRes);
            }

            $request->merge([
                'first_name' => $firstName,
                'middle_name' => $middleName,
                'last_name' => $lastName,
                'mother_maiden_name' => $request->input('mother_name'),
                'residence' => $request->input('residence') ?: 'N/A',
                'godfather' => $godfather,
                'godmother' => $godmother,
            ]);
        }

        if ($category === 'confirmation') {
            // Support both full_name (from certificate) and candidate_name (from edit form)
            $nameInput = $request->input('full_name') ?? $request->input('candidate_name');
            $candidateName = trim((string) $nameInput);
            $parts = preg_split('/\s+/', $candidateName);
            $firstName = $parts[0] ?? null;
            $middleName = null;
            $lastName = null;
            if (count($parts) === 1) {
                $firstName = $parts[0];
            } elseif (count($parts) === 2) {
                $firstName = $parts[0];
                $lastName = $parts[1];
            } else {
                $firstName = $parts[0];
                $lastName = $parts[count($parts) - 1];
                $middleName = implode(' ', array_slice($parts, 1, count($parts) - 2));
            }

            // Parse confirmation_date from text (M d, Y) to Y-m-d
            $confirmationDate = trim((string) $request->input('confirmation_date'));
            if ($confirmationDate !== '') {
                try {
                    $parsed = \Carbon\Carbon::parse($confirmationDate)->format('Y-m-d');
                    $request->merge(['confirmation_date' => $parsed]);
                } catch (\Exception $e) {
                    $request->merge(['confirmation_date' => null]);
                }
            } else {
                $request->merge(['confirmation_date' => null]);
            }

            $request->merge([
                'first_name' => $firstName,
                'middle_name' => $middleName,
                'last_name' => $lastName,
                'sponsors' => trim(
                    ($request->input('godfather_name') ?? '') .
                    ($request->input('godmother_name') ? ' & ' . $request->input('godmother_name') : '')
                ),
                'birthplace' => $request->input('birthplace') ?: 'N/A',
            ]);
            $request->offsetUnset('full_name');
        }

        if ($category === 'funeral') {
            $deceasedName = trim((string) $request->input('deceased_name'));
            if ($deceasedName === '') {
                $deceasedName = 'N/A';
            }
            $ageAtDeath = trim((string) $request->input('age'));
            if ($ageAtDeath === '') {
                $ageAtDeath = null;
            }
            $request->merge([
                'deceased_name'  => $deceasedName,
                'age_at_death'   => $ageAtDeath,
                'marital_status' => $request->input('civil_status'),
                'cemetery_name'  => $request->input('burial_place'),
                'residence'      => $request->input('residence') ?: 'N/A',
            ]);
        }

        if ($category === 'wedding') {
            $request->merge([
                'groom_parents_residence' => $request->input('groom_parents_residence')
                    ?: ($request->input('groom_residence') ?: 'N/A'),
                'bride_parents_residence' => $request->input('bride_parents_residence')
                    ?: ($request->input('bride_residence') ?: 'N/A'),
            ]);
        }

        $record->update($request->except(['_token', '_method', 'category']));

        // Bumalik sa tamang page (page_number ng record)
        $pageToReturn = $record->page_number ?? 1;
        
        return redirect()->route('records.index', [
            'category' => $category,
            'book_number' => $request->book_number,
            'page' => $pageToReturn,
        ])->with('success', 'Record successfully updated!');
    }

    public function destroy($id, Request $request)
    {
        $category = strtolower($request->input('category', $request->query('category', 'baptism')));
        $record = $this->resolveModel($category)->findOrFail($id);
        $bookNumber = $record->book_number ?? $request->input('book_number', $request->query('book_number', 1));
        $pageNumber = $record->page_number ?? 1;
        $record->delete();

        return redirect()->route('records.index', ['category' => $category, 'book_number' => $bookNumber, 'page' => $pageNumber])
                         ->with('success', 'Record deleted!');
    }

    public function store(Request $request)
    {
        $category = strtolower($request->category ?? '');
        
        $rules = [
            'category' => 'required|string',
            'book_number' => 'required|integer|between:1,24',
            'page_number' => 'required|integer|between:1,200',
            'line_number' => 'required|integer|between:1,10',
        ];

        if ($category === 'baptism') {
            $rules['candidate_name'] = 'required|string';
            $rules['birth_date'] = 'required|date';
            $rules['baptism_date'] = 'required|date';
            $rules['birth_place'] = 'nullable|string';
            $rules['father_name'] = 'required|string';
            $rules['mother_name'] = 'required|string';
            $rules['minister_name'] = 'required|string';
            $rules['legitimacy'] = 'nullable|string';
            $rules['residence'] = 'nullable|string';
            $rules['godfather_residence'] = 'nullable|string|max:255';
            $rules['godmother_residence'] = 'nullable|string|max:255';
        } elseif ($category === 'confirmation') {
            $rules['candidate_name'] = 'required|string';
            $rules['age'] = 'nullable|integer';
            $rules['mother_name'] = 'nullable|string';
            $rules['minister_name'] = 'nullable|string';
            $rules['place_of_baptism'] = 'nullable|string';
            $rules['parish_name'] = 'nullable|string';
            $rules['godfather_name'] = 'nullable|string';
            $rules['godfather_residence'] = 'nullable|string';
            $rules['godmother_name'] = 'nullable|string';
            $rules['godmother_residence'] = 'nullable|string';
            $rules['remarks'] = 'nullable|string';
            $rules['legitimacy'] = 'nullable|string';
        } elseif ($category === 'wedding') {
            $rules['groom_name'] = 'required|string';
            $rules['groom_age'] = 'required|integer';
            $rules['groom_status'] = 'required|string';
            $rules['groom_residence'] = 'required|string';
            $rules['groom_parents'] = 'required|string';
            $rules['groom_parents_residence'] = 'required|string';
            $rules['bride_name'] = 'required|string';
            $rules['bride_age'] = 'required|integer';
            $rules['bride_status'] = 'required|string';
            $rules['bride_residence'] = 'required|string';
            $rules['bride_parents'] = 'required|string';
            $rules['bride_parents_residence'] = 'required|string';
            $rules['minister_name'] = 'required|string';
            $rules['groom_birthplace'] = 'nullable|string';
            $rules['bride_birthplace'] = 'nullable|string';
            $rules['witness1_name'] = 'nullable|string';
            $rules['witness1_residence'] = 'nullable|string';
            $rules['witness2_name'] = 'nullable|string';
            $rules['witness2_residence'] = 'nullable|string';
            $rules['remarks'] = 'nullable|string';
            $rules['legitimacy'] = 'nullable|string';
        } elseif ($category === 'funeral') {
            $rules['deceased_name'] = 'required|string';
            $rules['death_date'] = 'required|date';
            $rules['burial_date'] = 'required|date';
            $rules['legitimacy'] = 'nullable|string';
        } else {
            $rules['legitimacy'] = 'nullable|string';
        }

        // ✅ BAGO: Bago mag-validate, i-parse muna ang YYYY/MM/DD date inputs (Baptism)
        if ($category === 'baptism') {
            foreach (['baptism_date', 'birth_date'] as $dateField) {
                if ($request->filled($dateField)) {
                    try {
                        $request->merge([
                            $dateField => \Carbon\Carbon::createFromFormat('Y/m/d', $request->$dateField)->format('Y-m-d'),
                        ]);
                    } catch (\Exception $e) {
                        try {
                            $request->merge([
                                $dateField => \Carbon\Carbon::parse($request->$dateField)->format('Y-m-d'),
                            ]);
                        } catch (\Exception $e2) {}
                    }
                }
            }
        }

        $request->validate($rules);

        $model = $this->resolveModel($category);
        $tableName = $model->getTable();

        if ($category === 'baptism') {
            $candidateName = trim((string) $request->input('candidate_name'));
            $parts = preg_split('/\s+/', $candidateName);

            $firstName = $parts[0] ?? null;
            $middleName = null;
            $lastName = null;

            if (count($parts) === 1) {
                $firstName = $parts[0];
            } elseif (count($parts) === 2) {
                $firstName = $parts[0];
                $lastName = $parts[1];
            } else {
                $firstName = $parts[0];
                $lastName = $parts[count($parts) - 1];
                $middleName = implode(' ', array_slice($parts, 1, count($parts) - 2));
            }

            if (!$firstName || !$lastName) {
                $request->validate([
                    'candidate_name' => [
                        function ($attribute, $value, $fail) {
                            $fail('Please provide a valid candidate name (First ... Surname).');
                        }
                    ],
                ]);
            }

            $exists = \App\Models\Baptism::where('first_name', $firstName)
                ->where('last_name', $lastName)
                ->whereDate('birth_date', $request->birth_date)
                ->exists();

            if ($exists) {
                $request->validate([
                    'candidate_name' => [
                        function ($attribute, $value, $fail) use ($firstName, $lastName, $request) {
                            $fail('A baptismal record for ' . $firstName . ' ' . $lastName . ' (born on ' . $request->birth_date . ') already exists.');
                        }
                    ],
                ]);
            }

            $godfather = trim((string) $request->input('godfather'));
            $godfatherRes = trim((string) $request->input('godfather_residence'));
            if ($godfatherRes !== '') {
                $godfather = trim($godfather . ($godfather !== '' ? ' — ' : '') . $godfatherRes);
            }

            $godmother = trim((string) $request->input('godmother'));
            $godmotherRes = trim((string) $request->input('godmother_residence'));
            if ($godmotherRes !== '') {
                $godmother = trim($godmother . ($godmother !== '' ? ' — ' : '') . $godmotherRes);
            }

            $request->merge([
                'first_name' => $firstName,
                'middle_name' => $middleName,
                'last_name' => $lastName,
                'mother_maiden_name' => $request->input('mother_name'),
                'residence' => $request->input('residence') ?: 'N/A',
                'godfather' => $godfather,
                'godmother' => $godmother,
            ]);
        }

        if ($category === 'confirmation') {
            $candidateName = trim((string) $request->input('candidate_name'));
            $parts = preg_split('/\s+/', $candidateName);
            $firstName = $parts[0] ?? null;
            $middleName = null;
            $lastName = null;
            if (count($parts) === 1) {
                $firstName = $parts[0];
            } elseif (count($parts) === 2) {
                $firstName = $parts[0];
                $lastName = $parts[1];
            } else {
                $firstName = $parts[0];
                $lastName = $parts[count($parts) - 1];
                $middleName = implode(' ', array_slice($parts, 1, count($parts) - 2));
            }

            $request->merge([
                'first_name' => $firstName,
                'middle_name' => $middleName,
                'last_name' => $lastName,
                'birthplace' => $request->input('birthplace') ?: 'N/A',
                'sponsors' => trim(
                    ($request->input('godfather_name') ?? '') .
                    ($request->input('godmother_name') ? ' & ' . $request->input('godmother_name') : '')
                ),
            ]);
        }

        if ($category === 'funeral') {
            $deceasedName = trim((string) $request->input('deceased_name'));
            if ($deceasedName === '') {
                $deceasedName = 'N/A';
            }

            $ageAtDeath = trim((string) $request->input('age'));
            if ($ageAtDeath === '') {
                $ageAtDeath = null;
            }

            $request->merge([
                'deceased_name'  => $deceasedName,
                'age_at_death'   => $ageAtDeath,
                'marital_status' => $request->input('civil_status'),
                'cemetery_name'  => $request->input('burial_place'),
                'residence'      => $request->input('residence') ?: 'N/A',
            ]);
        }

        if ($category === 'wedding') {
            if ($request->has('minister_name')) {
                $request->merge(['minister' => $request->input('minister_name')]);
            }

            $request->merge([
                'groom_parents_residence' => $request->input('groom_parents_residence')
                    ?: ($request->input('groom_residence') ?: 'N/A'),
                'bride_parents_residence' => $request->input('bride_parents_residence')
                    ?: ($request->input('bride_residence') ?: 'N/A'),
            ]);
        }

        $dbColumns = Schema::getColumnListing($tableName);
        $saveData = array_intersect_key($request->all(), array_flip($dbColumns));

        $model->fill($saveData)->save();

        return redirect()->route('records.index', [
            'category' => $category,
            'book_number' => $request->book_number,
            'page' => $request->page_number,
        ])->with('success', 'Record successfully saved!');
    }

    private function resolveModel($category)
    {
        return match (strtolower($category)) {
            'baptism' => new Baptism(),
            'communion' => new Communion(),
            'confirmation' => new Confirmation(),
            'wedding' => new Wedding(),
            'funeral' => new Funeral(),
            default => abort(400, 'Invalid category'),
        };
    }
}