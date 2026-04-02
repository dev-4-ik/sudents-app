<div class="rounded-3xl  border-slate-200 bg-white p-8 shadow-sm">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-semibold text-slate-900">Manage Courses</h1>
            <p class="text-sm text-slate-500">Create and manage your available courses.</p>
        </div>
    </div>

    <div class="mt-8 space-y-4">
        <div>
            <label for="name" class="block text-sm font-medium text-slate-700">Course Name</label>
            <input type="text" id="name" wire:model="name" class="mt-2 w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-sky-500 focus:bg-white focus:ring-2 focus:ring-sky-200" placeholder="Enter course name">
        </div>

        <button wire:click="addCourse" class="inline-flex items-center justify-center rounded-2xl bg-sky-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2">Add Course</button>
    </div>
</div>
