<?php include "head.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory Home</title>
    <style>
        body {
            font-family: sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        header {
            background: #34495e;
            color: #fff;
            padding: 20px;
            text-align: center;
        }
        .container {
            padding: 40px;
            text-align: center;
        }
        select, input[type="checkbox"] {
            margin: 10px;
            padding: 10px;
        }
        #info-box {
            margin-top: 20px;
            padding: 20px;
            background: #fff;
            border: 1px solid #ccc;
            display: none;
        }
        button {
            padding: 10px 20px;
            background: #3498db;
            color: #fff;
            border: none;
            cursor: pointer;
            margin-top: 10px;
        }
        footer {
            background: #34495e;
            color: #fff;
            text-align: center;
            padding: 10px;
            position: fixed;
            width: 100%;
            bottom: 0;
        }
    </style>
</head>
<body>

<header>
    <h1>Inventory Management System</h1>
</header>

<div class="container">
    <h3>Select Your Role</h3>
    <select id="roleDropdown">
        <option value="">-- Choose a role --</option>
        <option value="admin">Admin</option>
        <option value="manager">Manager</option>
        <option value="user">User</option>
    </select>

    <div>
        <label><input type="checkbox" id="features"> Show Features</label>
    </div>

    <button onclick="showRole()">View Role Info</button>

    <div id="info-box"></div>
</div>

<footer>&copy; <?= date("Y") ?> Inventory System</footer>

<script>
function showRole() {
    const roleData = {
        admin: {
            title: "System Administrator",
            desc: "Admins manage all users, settings, and global data.",
            features: [
                "Add, update, or delete users",
                "View all reports",
                "Monitor inventory and sales"
            ]
        },
        manager: {
            title: "Inventory Manager",
            desc: "Managers are responsible for products and stock.",
            features: [
                "Add or update products",
                "Check and update stock levels",
                "Approve customer orders",
                "Generate inventory reports"
            ]
        },
        user: {
            title: "Customer",
            desc: "Users can browse and place orders.",
            features: [
                "Browse available products",
                "Add items to cart",
                "Place orders",
                "View order history"
            ]
        }
    };

    const selected = document.getElementById("roleDropdown").value;
    const showFeatures = document.getElementById("features").checked;
    const infoBox = document.getElementById("info-box");

    if (!selected) {
        infoBox.innerHTML = "<p style='color:red'>Please select a role.</p>";
        infoBox.style.display = "block";
        return;
    }

    const data = roleData[selected];
    let content = `<h3>${data.title}</h3><p>${data.desc}</p>`;
    
    if (showFeatures) {
        content += "<h4>Features:</h4><ul>";
        data.features.forEach(f => content += `<li>${f}</li>`);
        content += "</ul>";
    }

    infoBox.innerHTML = content;
    infoBox.style.display = "block";
}
</script>

</body>
</html>
