<div>
    
    @include('livewire.admin.menu.about.modal-form')

    <div class="row">

        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-dark text-white"><h3 class="mt-2">About</h3></div>

                <div class="card-body">

                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <td>Title</td>
                                <td>Description</td>
                                <td>Link Youtube</td>
                                <td>Action</td>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($abouts as $about)
                                <tr>
                                    <td>{{ $about->title }}</td>
                                    <td>{{ $about->description }}</td>
                                    <td>{{ $about->youtube }}</td>
                                    <td>
                                        <a href="#" wire:click="editAbout({{ $about->id }})" data-bs-toggle="modal" data-bs-target="#updateAboutModal" class="btn btn-sm btn-success">
                                            <i class="mdi mdi-grease-pencil"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Nothing Data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    
                </div>
            </div>
        </div>
    </div>
</div>



@push('scripts')

<script>
    window.addEventListener('close-modal', event => {

        $('#updateAboutModal').modal('hide');
    });

</script>
    
@endpush