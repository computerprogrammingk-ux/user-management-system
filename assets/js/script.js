document.addEventListener('DOMContentLoaded', function() {
    const userForm = document.getElementById('userForm');
    const nameInput = document.getElementById('name');
    const ageInput = document.getElementById('age');
    const userTable = document.getElementById('userTable');

    // Handle form submission
    userForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const name = nameInput.value.trim();
        const age = ageInput.value.trim();

        if (!name || !age) {
            showError('Please fill in all fields.');
            return;
        }

        if (age <= 0) {
            showError('Age must be greater than 0.');
            return;
        }

        const formData = new FormData();
        formData.append('name', name);
        formData.append('age', age);

        fetch('api/add.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                addRowToTable(data.id, data.name, data.age, data.status);
                nameInput.value = '';
                ageInput.value = '';
                showSuccess('User added successfully!');
            } else {
                showError(data.message || 'Error adding user.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showError('An error occurred while adding the user.');
        });
    });

    // Handle toggle button clicks (using event delegation)
    userTable.addEventListener('click', function(e) {
        if (e.target.classList.contains('toggle-btn')) {
            const button = e.target;
            const row = button.closest('tr');
            const userId = row.dataset.id;

            button.disabled = true;

            const formData = new FormData();
            formData.append('id', userId);

            fetch('api/toggle.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const statusCell = row.querySelector('.status-cell');
                    statusCell.dataset.status = data.newStatus;
                    statusCell.textContent = data.newStatus == 1 ? 'Active' : 'Inactive';
                    showSuccess('Status updated successfully!');
                } else {
                    showError(data.message || 'Error updating status.');
                }
                button.disabled = false;
            })
            .catch(error => {
                console.error('Error:', error);
                showError('An error occurred while updating the status.');
                button.disabled = false;
            });
        }
    });

    // Helper function to add a new row to the table
    function addRowToTable(id, name, age, status) {
        const tbody = userTable.querySelector('tbody');
        const newRow = document.createElement('tr');
        newRow.dataset.id = id;
        newRow.innerHTML = `
            <td>${id}</td>
            <td>${escapeHtml(name)}</td>
            <td>${age}</td>
            <td class="status-cell" data-status="${status}">${status == 1 ? 'Active' : 'Inactive'}</td>
            <td><button class="toggle-btn">Toggle</button></td>
        `;
        tbody.insertBefore(newRow, tbody.firstChild);
    }

    // Helper function to escape HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Helper function to show error message
    function showError(message) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message show';
        errorDiv.textContent = message;
        userForm.appendChild(errorDiv);
        setTimeout(() => errorDiv.remove(), 5000);
    }

    // Helper function to show success message
    function showSuccess(message) {
        const successDiv = document.createElement('div');
        successDiv.className = 'success-message show';
        successDiv.textContent = message;
        userForm.appendChild(successDiv);
        setTimeout(() => successDiv.remove(), 5000);
    }
});
