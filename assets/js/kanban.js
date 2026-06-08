// ODE Kanban Board: Drag & Drop for case pipeline

let draggedCard = null;

function initKanban() {
    const cards = document.querySelectorAll('.pipe-card');
    const columns = document.querySelectorAll('.pipe-col');

    cards.forEach(card => {
        card.setAttribute('draggable', 'true');
        card.addEventListener('dragstart', handleDragStart);
        card.addEventListener('dragend', handleDragEnd);
    });

    columns.forEach(col => {
        col.addEventListener('dragover', handleDragOver);
        col.addEventListener('drop', handleDrop);
    });
}

function handleDragStart(e) {
    draggedCard = this;
    e.dataTransfer.setData('text/plain', this.dataset.caseId);
    this.style.opacity = '0.4';
}

function handleDragEnd(e) {
    if (draggedCard) draggedCard.style.opacity = '';
    draggedCard = null;
}

function handleDragOver(e) {
    e.preventDefault();
    e.dataTransfer.dropEffect = 'move';
}

async function handleDrop(e) {
    e.preventDefault();
    const targetCol = this.closest('.pipe-col');
    if (!targetCol || !draggedCard) return;

    const newStatus = targetCol.dataset.status;
    const caseId = draggedCard.dataset.caseId;

    if (!newStatus || !caseId) return;

    try {
        const formData = new URLSearchParams();
        formData.append('status', newStatus);
        formData.append('notes', 'Moved via drag & drop');

        const res = await fetch(`/cases/${caseId}/status`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: formData
        });

        if (res.redirected || res.ok) {
            // Reload page to reflect new column placement
            window.location.reload();
        } else {
            alert('Failed to move case');
        }
    } catch (err) {
        console.error(err);
        alert('Error moving case');
    } finally {
        draggedCard.style.opacity = '';
        draggedCard = null;
    }
}

// Initialize when DOM ready
document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('.pipe-card')) {
        initKanban();
    }
});