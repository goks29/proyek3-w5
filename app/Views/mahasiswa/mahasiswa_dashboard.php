<!DOCTYPE html>
<html>
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body>
    <h1 class="text-primary">Hai <?= esc(session()->get('full_name')) ?>!</h1>
    <hr>
    <h3 class="mb-3">Mata Kuliah yang Sudah Di-Enroll</h3>

    <table id="enrolledTable" class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Nama Mata Kuliah</th>
                <th>SKS</th>
            </tr>
        </thead>
        <tbody id="enrolledBody">
        </tbody>
    </table>
</body>

<script>
    const enrolledCourses = <?= json_encode($enrolledCourses ?? []) ?>;

    const tbody = document.getElementById('enrolledBody');

    if (enrolledCourses.length > 0) {
        enrolledCourses.forEach(course => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${course.course_name}</td>
                <td>${course.credits}</td>
            `;
            tbody.appendChild(row);
        });
    } else {
        const emptyRow = document.createElement('tr');
        emptyRow.innerHTML = `<td colspan="2" class="text-center">
            Belum ada mata kuliah yang diambil
        </td>`;
        tbody.appendChild(emptyRow);
    }
</script>
</html>