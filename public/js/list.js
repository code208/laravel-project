    // // Toggle all checkboxes
    //     function toggleAll() {
    //         const selectAll = document.getElementById('selectAll');
    //         const checkboxes = document.querySelectorAll('.student-checkbox');
            
    //         checkboxes.forEach(checkbox => {
    //             checkbox.checked = selectAll.checked;
    //         });
            
    //         updateSelectedInfo();
    //     }

    //     // Update selected info
    //     function updateSelectedInfo() {
    //         const selectedCount = document.querySelectorAll('.student-checkbox:checked').length;
    //         const infoElement = document.querySelector('.selected-info');
            
    //         if (selectedCount > 0) {
    //             infoElement.textContent = `${selectedCount} student(s) selected`;
    //             infoElement.style.color = '#4f46e5';
    //             infoElement.style.fontWeight = '600';
    //         } else {
    //             infoElement.textContent = 'Select students to delete multiple';
    //             infoElement.style.color = '#64748b';
    //             infoElement.style.fontWeight = 'normal';
    //         }
    //     }

    //     // Add event listeners to checkboxes
    //     document.addEventListener('DOMContentLoaded', function() {
    //         const checkboxes = document.querySelectorAll('.student-checkbox');
    //         checkboxes.forEach(checkbox => {
    //             checkbox.addEventListener('change', updateSelectedInfo);
    //         });

    //         // Add animation delay to rows
    //         const rows = document.querySelectorAll('.student-row');
    //         rows.forEach((row, index) => {
    //             row.style.animationDelay = `${index * 0.1}s`;
    //         });
    //     });

    //     // Search functionality enhancement
    //     document.querySelector('.search-input').addEventListener('input', function() {
    //         if (this.value.length > 0) {
    //             this.style.paddingLeft = '20px';
    //         } else {
    //             this.style.paddingLeft = '20px';
    //         }
    //     });