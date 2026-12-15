
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="deleteForm" method="POST" action="">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title" id="deleteTitle">Delete item?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p id="deleteMessage" class="mb-0"></p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="deleteSubmit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('click', function (event) {
        const trigger = event.target.closest('[data-bs-target="#deleteConfirmModal"]');
        if (!trigger) return;

        const form = document.getElementById('deleteForm');
        const title = document.getElementById('deleteTitle');
        const message = document.getElementById('deleteMessage');
        const submit = document.getElementById('deleteSubmit');

        form.setAttribute('action', trigger.getAttribute('data-action') || '');

        let methodInput = form.querySelector('input[name="_method"]');

        if (trigger.getAttribute('data-method') === 'DELETE') {
            if (!methodInput) {
                methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                form.appendChild(methodInput);
            }

            methodInput.value = 'DELETE';
        } else if (methodInput) {
            methodInput.remove();
        }

        title.textContent = trigger.getAttribute('data-title') || 'Delete item?';
        message.textContent = trigger.getAttribute('data-message') || '';
        submit.textContent = trigger.getAttribute('data-button') || 'Delete';
    });
</script>
