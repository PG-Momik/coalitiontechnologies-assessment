import Sortable from 'sortablejs';

document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('task-list');
    if (el) {
        Sortable.create(el, {
            animation: 150,
            ghostClass: 'bg-blue-100',
            onEnd: function (evt) {
                const itemEl = evt.item;
                // Get all task IDs in the new order
                const taskIds = Array.from(el.children).map(li => li.getAttribute('data-id'));
                
                // Send AJAX request to update order
                updateOrder(taskIds);
            },
        });
    }
});

function updateOrder(taskIds) {
    fetch('/tasks/reorder', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ order: taskIds })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            console.log('Order updated');
            // Optimistically update UI priority labels if needed
            // Rethink: The UI updates automatically via drag, but priorities (numbers) might not visually update unless we reload or handle it in JS.
            // For now, console log is fine. The user sees the drag result.
        }
    })
    .catch(error => console.error('Error:', error));
}
