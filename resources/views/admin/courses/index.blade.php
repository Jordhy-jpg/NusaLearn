<x-layouts.app title="Courses | Admin | NusaLearn">
    <div class="flex flex-col gap-6">
        <div class="flex items-center justify-between gap-4">
            <h1 class="text-3xl font-bold">Courses</h1>
            <a class="rounded-lg bg-brand px-4 py-2 font-semibold text-white" href="{{ route('admin.courses.create') }}" wire:navigate>Add course</a>
        </div>
        <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-surface">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 text-muted"><tr><th class="p-4">Title</th><th class="p-4">Subject</th><th class="p-4">Materials</th><th class="p-4">Status</th><th class="p-4">Actions</th></tr></thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr class="border-b border-slate-100 last:border-0">
                            <td class="p-4 font-medium">{{ $course->title }}</td>
                            <td class="p-4">{{ $course->subject->value }}</td>
                            <td class="p-4">
                                <a class="text-brand" href="{{ route('admin.courses.materials.index', $course) }}" wire:navigate>
                                    {{ $course->learning_materials_count }} materials
                                </a>
                            </td>
                            <td class="p-4">{{ $course->is_published ? 'Published' : 'Draft' }}</td>
                            <td class="p-4">
                                <div class="flex gap-3">
                                    <a class="text-brand" href="{{ route('admin.courses.edit', $course) }}" wire:navigate>Edit</a>
                                    <form method="post" action="{{ route('admin.courses.destroy', $course) }}" onsubmit="return confirm('Delete this course and its learning content?')">
                                        @csrf
                                        @method('delete')
                                        <button class="text-red-700">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="p-4 text-muted" colspan="5">No courses yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $courses->links() }}
    </div>
</x-layouts.app>
