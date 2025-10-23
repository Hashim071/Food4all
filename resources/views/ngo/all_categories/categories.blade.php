{{-- resources/views/ngo/all_categories/categories.blade.php --}}

@extends('layouts.ngo_layout')

@section('content')
    <div class="dashboard-body">
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('ngo.ngo_dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Categories</span></li>
                </ul>
            </div>
            <div class="flex-align gap-8 flex-wrap">
                <button type="button" class="btn btn-main text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8"
                    data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    Add New Category
                </button>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card overflow-hidden">
            <div class="card-body p-0 overflow-x-auto">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th class="text-gray-300">ID</th>
                            <th class="text-gray-300">Name</th>
                            <th class="text-gray-300">Description</th>
                            <th class="text-gray-300">Icon</th>
                            <th class="text-gray-300">Image</th>
                            <th class="text-gray-300">Status</th>
                            <th class="text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            @php
                                $statusClass = $category->is_active
                                    ? 'bg-success text-white'
                                    : 'bg-secondary text-white';
                                $statusText = $category->is_active ? 'Active' : 'Inactive';
                            @endphp
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $category->id }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $category->name }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $category->description }}</span></td>
                                <td>
                                    @if ($category->icon)
                                        <i class="ph {{ $category->icon }}" style="font-size: 24px;"></i>
                                        <div class="small text-gray-400">ph {{ $category->icon }}</div>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>

                                <td>
                                    @if ($category->image)
                                        <img src="{{ asset('storage/' . $category->image) }}" alt="image" class="rounded"
                                            style="width:48px;height:48px;object-fit:cover;">
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $statusClass }}">{{ $statusText }}</span>
                                </td>
                                <td class="d-flex gap-2">
                                    <button
                                        class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editCategoryModal{{ $category->id }}">Edit</button>
                                    <button
                                        class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteCategoryModal{{ $category->id }}">Delete</button>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editCategoryModal{{ $category->id }}" tabindex="-1"
                                aria-labelledby="editCategoryModalLabel{{ $category->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <form method="POST" action="{{ route('all_categories.update', $category->id) }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Category</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Category Name</label>
                                                        <input type="text" name="name" value="{{ $category->name }}"
                                                            class="form-control" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Icon (optional)</label>
                                                        <input type="text" name="icon" value="{{ $category->icon }}"
                                                            class="form-control" placeholder="e.g., ph ph-utensils">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label">Image (optional)</label>
                                                        <input type="file" name="image" class="form-control"
                                                            accept=".jpg,.jpeg,.png,.webp">
                                                        @if ($category->image)
                                                            <div class="mt-2">
                                                                <img src="{{ asset('storage/' . $category->image) }}"
                                                                    alt="image" class="rounded"
                                                                    style="width:64px;height:64px;object-fit:cover;">
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="col-md-6 mb-3 d-flex align-items-end">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" name="is_active"
                                                                id="is_active_{{ $category->id }}" value="1"
                                                                {{ $category->is_active ? 'checked' : '' }}>
                                                            <label class="form-check-label"
                                                                for="is_active_{{ $category->id }}">Active</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 mb-3">
                                                        <label class="form-label">Description</label>
                                                        <textarea name="description" class="form-control" rows="3">{{ $category->description }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-main">Update Category</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteCategoryModal{{ $category->id }}" tabindex="-1"
                                aria-labelledby="deleteCategoryModalLabel{{ $category->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form method="POST" action="{{ route('all_categories.destroy', $category->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Delete Category</h5>
                                                <button type="button" class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                Are you sure you want to delete category
                                                <strong>{{ $category->name }}</strong>?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-danger">Delete Category</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>

                <div class="p-3">
                    {{ $categories->links() }}
                </div>
            </div>
        </div>

        <!-- Add Category Modal -->
        <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form method="POST" action="{{ route('all_categories.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add New Category</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Category Name</label>
                                    <input type="text" name="name" class="form-control"
                                        placeholder="Category Name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Icon (optional)</label>
                                    <input type="text" name="icon" class="form-control"
                                        placeholder="e.g., ph ph-utensils">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Image (optional)</label>
                                    <input type="file" name="image" class="form-control"
                                        accept=".jpg,.jpeg,.png,.webp">
                                </div>
                                <div class="col-md-6 mb-3 d-flex align-items-end">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_active"
                                            id="is_active_new" value="1" checked>
                                        <label class="form-check-label" for="is_active_new">Active</label>
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="3" placeholder="Description"></textarea>
                                </div>
                            </div>
                            <div class="small text-muted">Tip: Icon may use your icon set class (e.g., <code>ph
                                    ph-utensils</code>).</div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-main">Add Category</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
