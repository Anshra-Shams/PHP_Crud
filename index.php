<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Registration Form</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">

<div class="container min-vh-100 d-flex justify-content-center align-items-center py-4">
    
    <div class="card shadow-lg p-4 style-card" style="max-width: 500px; width: 100%; border-radius: 12px;">
        <h4 class="text-center mb-4 text-primary fw-bold">Add New Member</h4>
        
        <form id="memberForm" method="POST" enctype="multipart/form-data">

            <input type="hidden" id="member_id" name="member_id">
            
            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">Full Name</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Enter full name" required>
            </div>

            <div class="mb-3">
                <label for="number" class="form-label fw-semibold">Phone Number</label>
                <input type="text" class="form-control" id="number" name="number" placeholder="03001234567" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold d-block">Gender</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="male" value="Male" checked>
                    <label class="form-check-label" for="male">Male</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="female" value="Female">
                    <label class="form-check-label" for="female">Female</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="other" value="Other">
                    <label class="form-check-label" for="other">Other</label>
                </div>
            </div>

            <div class="mb-4">
                <label for="image" class="form-label fw-semibold">Profile Image</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
            </div>

            <button type="submit" id="saveBtn" class="btn btn-primary w-100 fw-bold">Save Member</button>
        </form>
    </div>

    <div class="mt-5 mx-2 style-card" style="max-width: 800px; width: 100%;">
    <h4 class="text-center mb-3 text-secondary">Members List</h4>
    
    
    <div class="table-responsive bg-white p-3 shadow-sm rounded">
        <table class="table table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Number</th>
                <th>Gender</th>
                <th>Action</th> 
            </tr>
        </thead>
            <tbody id="memberTableBody">
            
            </tbody>
        </table>
    </div>


    <div id="paginationNav" class="d-flex justify-content-center mt-3"></div>
</div>
</div>


<script>

$(document).ready(function() {

    let allMembers = [];      
    let currentPage = 1;       
    const rowsPerPage = 3;    

    // -------------------------------------------------------------
    // 1. AJAX: Member Insert Event
    // -------------------------------------------------------------
    $("#memberForm").on("submit", function(e) {
        e.preventDefault();

        var formData = new FormData(this);

        $.ajax({
            url: "insert.php",
            type: "POST",
            data: formData,
            contentType: false, 
            processData: false, 
            success: function(response) {
                if (response.trim() === "success") {
                    alert("Member successfully add ho gaya!");
                    $("#memberForm")[0].reset(); 
                    loadMembersData();           
                } else {
                    alert("Error: " + response);
                }
            },
            error: function(xhr) {
                console.log("Insert Error:", xhr.responseText);
            }
        });
    });

    // -------------------------------------------------------------
    // 2. AJAX: Fetch All Members (JSON)
    // -------------------------------------------------------------
    function loadMembersData() {
        $.ajax({
            url: "fetch.php",
            type: "GET",
            dataType: "json",
            success: function(data) {
                allMembers = data; 
                renderTable(currentPage); 
            },
            error: function(xhr) {
                console.log("Fetch Error:", xhr.responseText);
            }
        });
    }

    // Initial Load
    loadMembersData();

    // -------------------------------------------------------------
    // 3. Render Table Function
    // -------------------------------------------------------------
    function renderTable(page) {
        currentPage = page;
        let tbody = $("#memberTableBody");
        tbody.empty();

        // Total 5 columns hain (Image, Name, Number, Gender, Action)
        if (allMembers.length === 0) {
            tbody.html('<tr><td colspan="5" class="text-center">Koi record nahi mila</td></tr>');
            $("#paginationNav").empty();
            return;
        }

        let start = (page - 1) * rowsPerPage;
        let end = start + rowsPerPage;
        let paginatedItems = allMembers.slice(start, end);

        paginatedItems.forEach(function(member) {
            let row = `<tr>
                <td>
                    <img src="${member.image}" class="rounded-circle" width="50" height="50" style="object-fit: cover;">
                </td>
                <td class="fw-semibold">${member.name}</td>
                <td>${member.number}</td>
                <td><span class="badge bg-secondary">${member.gender}</span></td>
                <td>
                    
                    <a href="update.php?id=${member.id}" class="btn btn-sm btn-warning">Edit</a>
        
                    <button class="btn btn-sm btn-danger delete-btn" data-id="${member.id}">Delete</button>
                </td>
            </tr>`;
            tbody.append(row);
        });

        renderPaginationButtons();
    }

    // -------------------------------------------------------------
    // 4. Pagination Buttons
    // -------------------------------------------------------------
    function renderPaginationButtons() {
        let totalPages = Math.ceil(allMembers.length / rowsPerPage);
        let nav = $("#paginationNav");
        nav.empty();

        if (totalPages <= 1) return; 

        let ul = $('<ul class="pagination"></ul>');

        for (let i = 1; i <= totalPages; i++) {
            let activeClass = (i === currentPage) ? 'active' : '';
            let li = `<li class="page-item ${activeClass}">
                        <a class="page-link page-btn" href="#" data-page="${i}">${i}</a>
                      </li>`;
            ul.append(li);
        }

        nav.append(ul);
    }

    // Pagination Click
    $(document).on("click", ".page-btn", function(e) {
        e.preventDefault();
        let selectedPage = $(this).data("page");
        renderTable(selectedPage);
    });

    // -------------------------------------------------------------
    // 5. AJAX: Delete Member Event
    // -------------------------------------------------------------
    $(document).on("click", ".delete-btn", function() {
        let id = $(this).data("id");

        if (confirm("Kya aap waqai is record ko delete karna chahte hain?")) {
            $.ajax({
                url: "delete.php",
                type: "POST",
                data: { id: id },
                success: function(response) {
                    if (response.trim() === "success") {
                        loadMembersData(); // Table bina refresh hue reload hoga
                    } else {
                        alert("Error: " + response);
                    }
                }
            });
        }
    });

});</script>
</body>
</html>