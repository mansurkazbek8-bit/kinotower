<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * CRUD стран.
 */
class CountryController extends Controller
{
    /** Список стран */
    public function index(): View
    {
        $countries = Country::withCount('films')->orderBy('name')->paginate(15);

        return view('admin.countries.index', compact('countries'));
    }

    /** Форма добавления страны */
    public function create(): View
    {
        return view('admin.countries.form', ['country' => new Country()]);
    }

    /** Сохранение новой страны */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        Country::create($data);

        return redirect()->route('admin.countries.index')
            ->with('success', "Страна «{$data['name']}» добавлена.");
    }

    /** Форма изменения страны */
    public function edit(Country $country): View
    {
        return view('admin.countries.form', compact('country'));
    }

    /** Сохранение изменений страны */
    public function update(Request $request, Country $country): RedirectResponse
    {
        $country->update($this->validated($request, $country));

        return redirect()->route('admin.countries.index')
            ->with('success', "Страна «{$country->name}» изменена.");
    }

    /** Удаление страны */
    public function destroy(Country $country): RedirectResponse
    {
        if ($country->films()->withTrashed()->exists()) {
            return back()->with('error', "Нельзя удалить страну «{$country->name}»: к ней привязаны фильмы.");
        }

        $country->delete();

        return redirect()->route('admin.countries.index')
            ->with('success', "Страна «{$country->name}» удалена.");
    }

    private function validated(Request $request, ?Country $country = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('countries', 'name')->ignore($country)],
        ]);
    }
}
