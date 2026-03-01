function openEditModal(id, name, email) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_email').value = email;
    
    // Tampilkan modal dengan menghapus class 'hidden'
    document.getElementById('editModal').classList.remove('hidden');
}

function closeEditModal() {
    // Sembunyikan modal dengan menambah class 'hidden'
    document.getElementById('editModal').classList.add('hidden');
}

// Update fungsi updateContact agar menutup modal setelah sukses
function updateContact() {
    let id = document.getElementById('edit_id').value;
    let name = document.getElementById('edit_name').value;
    let email = document.getElementById('edit_email').value;

    fetch(`/admin/contacts/${id}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify({ name: name, email: email })
    })
    .then(response => response.json())
    .then(res => {
        if (res.status === 'success') {
            alert("Data berhasil diupdate!");
            closeEditModal(); // Tutup modal
            location.reload(); 
        }
    });
}