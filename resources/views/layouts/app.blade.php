<!DOCTYPE html>
<html>
<head>
<title>Warehouse System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
display:flex;
min-height:100vh;
}

.sidebar{
width:250px;
background:#2c3e50;
color:white;
padding:20px;
}

.sidebar a{
color:white;
display:block;
padding:10px;
text-decoration:none;
}

.sidebar a:hover{
background:#34495e;
}

.content{
flex:1;
padding:20px;
}

.navbar{
background:#f8f9fa;
}

</style>

</head>

<body>

<!-- Sidebar -->
<div class="sidebar">

<h4>Dashboard</h4>

<a href="/warehouse">Warehouse Management</a>
<a href="{{ route('store.index') }}">Store Management</a>
<hr>

<form method="POST" action="/logout">
@csrf
<button class="btn btn-danger w-100">Logout</button>
</form>

</div>


<!-- Content -->
<div class="content">

<nav class="navbar mb-3">
<div class="container-fluid">
<h5>Warehouse Management System</h5>
</div>
</nav>

@yield('content')

</div>

</body>
</html>