<?php

namespace App\Http\Controllers;

use App\Models\AuthorModel;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function ShowAllAuthors()
    {
        return response()->json(AuthorModel::all());
    }

    public function ShowOneAuthor($id)
    {
        $author = AuthorModel::findOrFail($id);
        return response()->json($author);
    }

    public function Create(Request $request)
    {
        $author = AuthorModel::create($request->all());

        return response()->json($author, 201);
    }

    public function Update(Request $request, $id)
    {
        $author = AuthorModel::findOrFail($id);
        $author->update($request->all());

        return response()->json($author, 200);
    }

    public function Delete($id)
    {
        $author = AuthorModel::findOrFail($id);
        $author->delete();

        return response()->json(["message" => "Deleted successfully"], 200);
    }
}