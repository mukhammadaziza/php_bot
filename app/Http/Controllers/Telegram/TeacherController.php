<?php

namespace App\Http\Controllers\Telegram;

use App\Actions\Teacher\DeleteTeacherAction;
use App\Actions\Teacher\GetTeachersAction;
use App\Actions\Teacher\GetTeacherAction;
use App\Actions\Teacher\StoreTeacherAction;
use App\Actions\Teacher\UpdateTeacherAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Teacher\DeleteTeacherRequest;
use App\Http\Requests\Teacher\StoreTeacherRequest;
use App\Http\Requests\Teacher\UpdateTeacherRequest;
use App\Models\Teacher;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = app(GetTeachersAction::class)->execute();

        return view('Pages.Teachers.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Pages.Teachers.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param StoreTeacherRequest $request
     * @param StoreTeachersAction $action
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(
        StoreTeacherRequest $request,
        StoreTeacherAction $action
    ): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()->route('teachers.index');
    }

    /**
     * Display the specified resource.
     * @param Teacher $teacher
     * @param GetTeacherAction $action
     * @return \Illuminate\View\View
     */
    public function show(
        Teacher $teacher, 
        GetTeacherAction $action
    ): View
    {
        $teacher = $action->execute($teacher);

        return view('Pages.Teachers.show', compact('teacher'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param Teacher $teacher
     * @param GetTeacherAction $action
     * @return \Illuminate\View\View
     */
    public function edit(
        Teacher $teacher,
        GetTeacherAction $action
    ): View
    {
        $teacher = $action->execute($teacher);

        return view('Pages.Teachers.edit', compact('teacher'));
    }

    /**
     * Update the specified resource in storage.
     * @param UpdateTeacherRequest $request
     * @param Teacher $teacher
     * @param UpdateTeacherAction $action
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(
        UpdateTeacherRequest $request, 
        Teacher $teacher,
        UpdateTeacherAction $action
    ): RedirectResponse
    {
        $action->execute($teacher, $request->validated());

        return redirect()->route('teachers.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param Teacher $teacher
     * @param DeleteTeacherAction $action
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(
        Teacher $teacher,
        DeleteTeacherAction $action
    ): RedirectResponse
    {
        $action->execute($teacher);

        return redirect()->route('teachers.index');
    }
}
