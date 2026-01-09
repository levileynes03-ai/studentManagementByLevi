// script.js - Handles frontend logic for Student Management System

document.addEventListener('DOMContentLoaded', function() {
    loadStudents();
    loadCourses();
    loadEnrollments();
    loadGrades();
    populateStudentSelect();
    populateCourseSelect();
    populateEnrollmentSelect();
    let editMode = false;
    const editBtn = document.getElementById('editBtn');
    editBtn && editBtn.addEventListener('click', function() {
        editMode = !editMode;
        if (editMode) enableEditMode(); else disableEditMode();
        editBtn.textContent = editMode ? 'Done' : 'Edit';
    });
    
    // Settings buttons
    document.getElementById('backupBtn').addEventListener('click', function() {
        if (confirm('Download a backup of all data?')) {
            window.location.href = 'backup.php';
        }
    });

    document.getElementById('clearBtn').addEventListener('click', function() {
        if (confirm('⚠️ WARNING: This will delete ALL data from the database!\n\nAre you sure you want to continue?\n\nMake sure you have a backup first!')) {
            if (confirm('Last confirmation: Delete everything?')) {
                fetch('clear.php', { method: 'POST' })
                    .then(res => res.json())
                    .then(data => {
                        alert(data.message);
                        if (data.success) {
                            // Reload all data (will be empty)
                            loadStudents();
                            loadCourses();
                            loadEnrollments();
                            loadGrades();
                            populateStudentSelect();
                            populateCourseSelect();
                            populateEnrollmentSelect();
                        }
                    })
                    .catch(err => alert('Error clearing data: ' + err));
            }
        }
    });

    document.getElementById('restoreForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const fileInput = document.getElementById('backupFile');
        if (!fileInput.files.length) {
            alert('Please select a backup file');
            return;
        }
        
        if (confirm('⚠️ Restore will replace all current data with the backup.\n\nContinue?')) {
            const formData = new FormData();
            formData.append('backup_file', fileInput.files[0]);
            
            fetch('restore.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    // Reload all data
                    loadStudents();
                    loadCourses();
                    loadEnrollments();
                    loadGrades();
                    populateStudentSelect();
                    populateCourseSelect();
                    populateEnrollmentSelect();
                    fileInput.value = '';
                }
            })
            .catch(err => alert('Error restoring data: ' + err));
        }
    });

    document.getElementById('studentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        fetch('students.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.text())
        .then(text => {
            let data = null;
            try {
                data = JSON.parse(text);
            } catch (ex) {
                data = { success: false, message: text || 'Unexpected server response' };
            }
            if (data.success) {
                alert(data.message || 'Student added');
                loadStudents();
                populateStudentSelect();
                e.target.reset();
            } else {
                alert(data.message || 'Failed to add student');
            }
        })
        .catch(err => alert('Error adding student: ' + err));
    });

    document.getElementById('courseForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        fetch('courses.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.text())
        .then(msg => {
            alert(msg);
            loadCourses();
            populateCourseSelect();
            e.target.reset();
        });
    });

    document.getElementById('enrollForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        fetch('enrollments.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.text())
        .then(msg => {
            alert(msg);
            loadEnrollments();
            populateEnrollmentSelect();
            e.target.reset();
        });
    });

    document.getElementById('gradeForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        fetch('grades.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.text())
        .then(msg => {
            alert(msg);
            loadGrades();
            e.target.reset();
        });
    });
});

function loadStudents() {
    fetch('students.php')
        .then(res => res.json())
        .then(data => {
            const tbody = document.querySelector('#studentsTable tbody');
            tbody.innerHTML = '';
            data.forEach(student => {
                const tr = document.createElement('tr');
                tr.dataset.id = student.id;
                tr.innerHTML = `
                    <td>${student.student_code || student.id}</td>
                    <td>${student.first_name}</td>
                    <td>${student.last_name}</td>
                    <td>${student.email}</td>
                    <td>${student.date_of_birth}</td>
                `;
                tbody.appendChild(tr);
            });
        });
}

function loadCourses() {
    fetch('courses.php')
        .then(res => res.json())
        .then(data => {
            const tbody = document.querySelector('#coursesTable tbody');
            tbody.innerHTML = '';
            data.forEach(course => {
                const tr = document.createElement('tr');
                tr.dataset.id = course.id;
                tr.innerHTML = `
                    <td>${course.id}</td>
                    <td>${course.course_name}</td>
                    <td>${course.course_code}</td>
                `;
                tbody.appendChild(tr);
            });
        });
}

function loadEnrollments() {
    fetch('enrollments.php')
        .then(res => res.json())
        .then(data => {
            const tbody = document.querySelector('#enrollmentsTable tbody');
            tbody.innerHTML = '';
            data.forEach(enrollment => {
                const tr = document.createElement('tr');
                tr.dataset.id = enrollment.id;
                tr.innerHTML = `
                    <td>${enrollment.id}</td>
                    <td>${enrollment.student_code || enrollment.student_id}</td>
                    <td>${enrollment.course_id}</td>
                    <td>${enrollment.enrollment_date}</td>
                `;
                tbody.appendChild(tr);
            });
        });
}

function loadGrades() {
    fetch('grades.php')
        .then(res => res.json())
        .then(data => {
            const tbody = document.querySelector('#gradesTable tbody');
            tbody.innerHTML = '';
            data.forEach(grade => {
                const tr = document.createElement('tr');
                tr.dataset.id = grade.id;
                tr.innerHTML = `
                    <td>${grade.id}</td>
                    <td>${grade.enrollment_id}</td>
                    <td>${grade.grade}</td>
                `;
                tbody.appendChild(tr);
            });
        });
}

function enableEditMode() {
    ['studentsTable','coursesTable','enrollmentsTable','gradesTable'].forEach(id => {
        const table = document.getElementById(id);
        if (!table) return;
        const thead = table.querySelector('thead tr');
        if (!thead.querySelector('.actions-th')) {
            const th = document.createElement('th'); th.className='actions-th'; th.textContent='Actions'; thead.appendChild(th);
        }
        const tbody = table.querySelector('tbody');
        Array.from(tbody.children).forEach(tr => {
            // make editable cells
            Array.from(tr.children).forEach((td, idx) => {
                // skip id column for some tables
                td.contentEditable = true;
                td.style.background = '#fff8f2';
            });
            // add actions cell
            if (!tr.querySelector('.row-actions')) {
                const actionTd = document.createElement('td'); actionTd.className='row-actions';
                const saveBtn = document.createElement('button'); saveBtn.className='row-action-btn row-save'; saveBtn.textContent='Save';
                const delBtn = document.createElement('button'); delBtn.className='row-action-btn row-delete'; delBtn.textContent='Delete';
                actionTd.appendChild(saveBtn); actionTd.appendChild(delBtn); tr.appendChild(actionTd);
                saveBtn.addEventListener('click', () => saveRow(table, tr));
                delBtn.addEventListener('click', () => deleteRow(table, tr));
            }
        });
    });
}

function disableEditMode() {
    ['studentsTable','coursesTable','enrollmentsTable','gradesTable'].forEach(id => {
        const table = document.getElementById(id);
        if (!table) return;
        const thead = table.querySelector('thead tr');
        const actTh = thead.querySelector('.actions-th'); if (actTh) actTh.remove();
        const tbody = table.querySelector('tbody');
        Array.from(tbody.children).forEach(tr => {
            Array.from(tr.children).forEach(td => { td.contentEditable = false; td.style.background = ''; });
            const actionTd = tr.querySelector('.row-actions'); if (actionTd) actionTd.remove();
        });
    });
}

function saveRow(table, tr) {
    const tableId = table.id;
    const id = tr.dataset.id;
    let payload = new FormData();
    payload.append('action','update');
    payload.append('id', id);
    if (tableId === 'studentsTable') {
        payload.append('student_code', tr.children[0].textContent.trim());
        payload.append('first_name', tr.children[1].textContent.trim());
        payload.append('last_name', tr.children[2].textContent.trim());
        payload.append('email', tr.children[3].textContent.trim());
        payload.append('date_of_birth', tr.children[4].textContent.trim());
        fetch('students.php', { method:'POST', body: payload }).then(r=>r.json()).then(res=>{ alert(res.message||'Saved'); loadStudents(); populateStudentSelect(); });
    } else if (tableId === 'coursesTable') {
        payload.append('course_name', tr.children[1].textContent.trim());
        payload.append('course_code', tr.children[2].textContent.trim());
        fetch('courses.php', { method:'POST', body: payload }).then(r=>r.json()).then(res=>{ alert(res.message||'Saved'); loadCourses(); populateCourseSelect(); });
    } else if (tableId === 'enrollmentsTable') {
        payload.append('course_id', tr.children[2].textContent.trim());
        payload.append('enrollment_date', tr.children[3].textContent.trim());
        fetch('enrollments.php', { method:'POST', body: payload }).then(r=>r.json()).then(res=>{ alert(res.message||'Saved'); loadEnrollments(); populateEnrollmentSelect(); });
    } else if (tableId === 'gradesTable') {
        payload.append('grade', tr.children[2].textContent.trim());
        fetch('grades.php', { method:'POST', body: payload }).then(r=>r.json()).then(res=>{ alert(res.message||'Saved'); loadGrades(); });
    }
}

function deleteRow(table, tr) {
    if (!confirm('Delete this row?')) return;
    const tableId = table.id; const id = tr.dataset.id;
    const payload = new FormData(); payload.append('action','delete'); payload.append('id', id);
    let url = 'students.php';
    if (tableId === 'studentsTable') url='students.php';
    else if (tableId === 'coursesTable') url='courses.php';
    else if (tableId === 'enrollmentsTable') url='enrollments.php';
    else if (tableId === 'gradesTable') url='grades.php';
    fetch(url, { method:'POST', body: payload }).then(r=>r.json()).then(res=>{ alert(res.message||'Deleted'); loadStudents(); loadCourses(); loadEnrollments(); loadGrades(); populateStudentSelect(); populateCourseSelect(); populateEnrollmentSelect(); });
}

function populateStudentSelect() {
    fetch('students.php')
        .then(res => res.json())
        .then(data => {
            const select = document.getElementById('studentSelect');
            select.innerHTML = '<option value="">Select Student</option>';
            data.forEach(student => {
                const option = document.createElement('option');
                option.value = student.id;
                option.textContent = `${student.student_code || student.id} - ${student.first_name} ${student.last_name}`;
                select.appendChild(option);
            });
        });
}

function populateCourseSelect() {
    fetch('courses.php')
        .then(res => res.json())
        .then(data => {
            const select = document.getElementById('courseSelect');
            select.innerHTML = '<option value="">Select Course</option>';
            data.forEach(course => {
                const option = document.createElement('option');
                option.value = course.id;
                option.textContent = course.course_name;
                select.appendChild(option);
            });
        });
}

function populateEnrollmentSelect() {
    fetch('enrollments.php')
        .then(res => res.json())
        .then(data => {
            const select = document.getElementById('enrollmentSelect');
            select.innerHTML = '<option value="">Select Enrollment</option>';
            data.forEach(enrollment => {
                const option = document.createElement('option');
                option.value = enrollment.id;
                option.textContent = `Student ${enrollment.student_id} - Course ${enrollment.course_id}`;
                select.appendChild(option);
            });
        });
}

