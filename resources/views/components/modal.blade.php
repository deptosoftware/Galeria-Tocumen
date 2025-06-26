<!-- Modal con fondo difuminado -->
<div id="modal" class="fixed inset-0 bg-white/30 backdrop-blur-sm hidden items-center justify-center z-50">
    <img id="modal-img" class="max-w-4xl max-h-[90vh] border-4 border-white rounded shadow-lg" />
</div>

<script>
    function openModal(src) {
        const modal = document.getElementById('modal');
        const img = document.getElementById('modal-img');
        img.src = src;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        const modal = document.getElementById('modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const modal = document.getElementById('modal');
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    });

    function copyToClipboard(url) {
        navigator.clipboard.writeText(url).then(() => {
            alert("Copiado:\n" + url);
        });
    }
</script>
