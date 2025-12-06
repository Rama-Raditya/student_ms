/**
 * Live Search Functionality
 * Filter siswa berdasarkan nama atau jurusan tanpa reload
 */
document.getElementById('searchInput').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const cards = document.querySelectorAll('.student-card');
    let visibleCount = 0;

    cards.forEach(card => {
        const name = card.getAttribute('data-name');
        const major = card.getAttribute('data-major');
        
        if(name.includes(searchTerm) || major.includes(searchTerm)) {
            card.style.display = 'block';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    // Show/hide no results message
    const noResults = document.getElementById('noResults');
    const studentGrid = document.getElementById('studentGrid');
    
    if(visibleCount === 0) {
        noResults.classList.remove('hidden');
        studentGrid.classList.add('hidden');
    } else {
        noResults.classList.add('hidden');
        studentGrid.classList.remove('hidden');
    }
});

/**
 * Open Modal dengan detail siswa
 */
function openModal(student) {
    const modal = document.getElementById('detailModal');
    const content = document.getElementById('modalContent');
    
    // Generate modal content
    content.innerHTML = `
        <div class="text-center mb-6">
            ${student.photo_path !== 'uploads/default.jpg' && fileExists(student.photo_path) 
                ? `<img src="${student.photo_path}" alt="${student.full_name}" class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-indigo-200 shadow-xl">`
                : `<div class="w-40 h-40 rounded-full mx-auto bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center border-4 border-indigo-200 shadow-xl">
                    <i class="fas fa-user text-6xl text-white"></i>
                   </div>`
            }
        </div>
        
        <div class="space-y-4">
            <div class="bg-gray-50 p-4 rounded-lg">
                <label class="text-sm text-gray-500 font-semibold">Full Name</label>
                <p class="text-lg font-bold text-gray-800">${escapeHtml(student.full_name)}</p>
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg">
                <label class="text-sm text-gray-500 font-semibold">NIM</label>
                <p class="text-lg text-gray-800">${escapeHtml(student.nim)}</p>
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg">
                <label class="text-sm text-gray-500 font-semibold">Email</label>
                <p class="text-lg text-gray-800">${escapeHtml(student.email)}</p>
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg">
                <label class="text-sm text-gray-500 font-semibold">Major</label>
                <p class="text-lg text-gray-800">${escapeHtml(student.major)}</p>
            </div>
            
            <div class="bg-gray-50 p-4 rounded-lg">
                <label class="text-sm text-gray-500 font-semibold">Biography</label>
                <p class="text-gray-700 leading-relaxed">${escapeHtml(student.bio)}</p>
            </div>
        </div>
    `;
    
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden'; // Prevent background scroll
}

/**
 * Close Modal
 */
function closeModal() {
    const modal = document.getElementById('detailModal');
    modal.classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Close modal ketika klik di luar content
document.getElementById('detailModal').addEventListener('click', function(e) {
    if(e.target === this) {
        closeModal();
    }
});

// Helper function untuk escape HTML (mencegah XSS)
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

// Helper untuk cek file exists (simplified for frontend)
function fileExists(path) {
    return path && path !== 'uploads/default.jpg';
}

// Confirmation untuk delete (akan digunakan di admin panel)
function confirmDelete(id, name) {
    if(confirm(`Are you sure you want to delete ${name}?`)) {
        window.location.href = `delete.php?id=${id}`;
    }
}