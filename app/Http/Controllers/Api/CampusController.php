<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campus;
use Illuminate\Http\Request;

class CampusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        return $this->handle(fn() => Campus::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return $this->handle(function () use ($request) {
            return Campus::create($request->all());
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

        return $this->handle(function () use ($id) {
            $campus = Campus::findOrFail($id);
            return $campus;
        });
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return $this->handle(function () use ($request, $id) {
            $campus = Campus::findOrFail($id);
            $campus->update($request->all());
            return $campus;
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return $this->handle(function () use ($id) {
            $campus = Campus::findOrFail($id);
            $campus->delete();
            return response()->json(['message' => 'Campus deleted successfully']);
        });
    }
}
