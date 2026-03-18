{{-- File Attachment Component --}}
<div class="card mb-3" id="attachments-section">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-paperclip"></i> Attachments</h6>
        @if($canUpload ?? true)
        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
            <i class="bi bi-upload"></i> Upload File
        </button>
        @endif
    </div>
    <div class="card-body">
        <div id="attachments-list">
            @forelse($attachments as $attachment)
            <div class="d-flex align-items-center justify-content-between border-bottom py-2" id="attachment-{{ $attachment->id }}">
                <div class="d-flex align-items-center flex-grow-1">
                    @if($attachment->isImage())
                        <i class="bi bi-file-earmark-image text-primary fs-4 me-2"></i>
                    @else
                        <i class="bi bi-file-earmark text-secondary fs-4 me-2"></i>
                    @endif
                    <div>
                        <div><strong>{{ $attachment->file_name }}</strong></div>
                        <small class="text-muted">
                            {{ $attachment->formatted_size }} • 
                            Uploaded by {{ $attachment->uploader->name ?? 'System' }} • 
                            {{ $attachment->created_at->diffForHumans() }}
                        </small>
                        @if($attachment->description)
                        <div><small class="text-muted">{{ $attachment->description }}</small></div>
                        @endif
                    </div>
                </div>
                <div>
                    <a href="{{ route('attachments.download', $attachment) }}" class="btn btn-sm btn-outline-primary ajax-optout" data-no-ajax title="Download">
                        <i class="bi bi-download"></i>
                    </a>
                    @if($attachment->isImage())
                    <button type="button" class="btn btn-sm btn-outline-info" onclick="viewImage('{{ $attachment->url }}')" title="Preview">
                        <i class="bi bi-eye"></i>
                    </button>
                    @endif
                    @if($canDelete ?? true)
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteAttachment({{ $attachment->id }})" title="Delete">
                        <i class="bi bi-trash"></i>
                    </button>
                    @endif
                </div>
            </div>
            @empty
            <p class="text-muted text-center mb-0">No attachments yet</p>
            @endforelse
        </div>
    </div>
</div>

{{-- Upload Modal --}}
@if($canUpload ?? true)
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload File</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="uploadForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="attachable_type" value="{{ $attachableType }}">
                <input type="hidden" name="attachable_id" value="{{ $attachableId }}">
                
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select File</label>
                        <input type="file" class="form-control" name="file" required>
                        <small class="text-muted">Max size: 10MB. Allowed types: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, ZIP</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description (Optional)</label>
                        <input type="text" class="form-control" name="description" placeholder="Brief description of this file">
                    </div>
                    <div id="upload-progress" class="progress d-none mb-3" style="height: 25px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%">0%</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload"></i> Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- Image Preview Modal --}}
<div class="modal fade" id="imagePreviewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Image Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="preview-image" src="" class="img-fluid" alt="Preview">
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Handle file upload
document.getElementById('uploadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const progressBar = document.querySelector('#upload-progress .progress-bar');
    const progressContainer = document.getElementById('upload-progress');
    
    progressContainer.classList.remove('d-none');
    
    fetch('{{ route('attachments.upload') }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Close modal
            bootstrap.Modal.getInstance(document.getElementById('uploadModal')).hide();
            
            // Reset form
            document.getElementById('uploadForm').reset();
            progressContainer.classList.add('d-none');
            progressBar.style.width = '0%';
            
            // Reload page to show new attachment
            location.reload();
        } else {
            alert('Upload failed: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Upload failed. Please try again.');
    });
});

// Delete attachment
function deleteAttachment(id) {
    if (!confirm('Are you sure you want to delete this file?')) {
        return;
    }
    
    fetch(`/attachments/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById(`attachment-${id}`).remove();
            
            // Check if no more attachments
            const list = document.getElementById('attachments-list');
            if (list.children.length === 0) {
                list.innerHTML = '<p class="text-muted text-center mb-0">No attachments yet</p>';
            }
        } else {
            alert('Delete failed: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Delete failed. Please try again.');
    });
}

// View image
function viewImage(url) {
    document.getElementById('preview-image').src = url;
    new bootstrap.Modal(document.getElementById('imagePreviewModal')).show();
}
</script>
@endpush
