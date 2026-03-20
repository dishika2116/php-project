<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="css/bootstrap.min.css" />

<title>Govt Job Portal</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, sans-serif;
}

body{
    background:#f4f4f4;
}

/* Navbar */
nav{
    background:#0d47a1;
    padding:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

nav h1{
    color:white;
}

nav ul{
    list-style:none;
    display:flex;
}

nav ul li{
    margin:0 15px;
}

nav ul li a{
    color:white;
    text-decoration:none;
    font-weight:bold;
}

/* Hero Section */
.hero{
    height:80vh;
    background:linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
    url('https://images.unsplash.com/photo-1521791136064-7986c2920216');
    background-size:cover;
    background-position:center;
    display:flex;
    justify-content:center;
    align-items:center;
    color:white;
    text-align:center;
}

.hero h2{
    font-size:40px;
}

.hero p{
    margin:10px 0;
    font-size:18px;
}

.hero button{
    padding:10px 20px;
    background:#ff9800;
    border:none;
    color:white;
    cursor:pointer;
}

/* Jobs Section */
.jobs{
    padding:40px;
    text-align:center;
}

.jobs h2{
    margin-bottom:20px;
}

.job-container{
    display:flex;
    justify-content:center;
    gap:20px;
    flex-wrap:wrap;
}

.job-card{
    background:white;
    padding:20px;
    width:250px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.job-card h3{
    margin-bottom:10px;
}

.job-card button{
    margin-top:10px;
    padding:8px 15px;
    background:#0d47a1;
    color:white;
    border:none;
    cursor:pointer;
}

/* Footer */
footer{
    background:#0d47a1;
    color:white;
    text-align:center;
    padding:15px;
    margin-top:20px;
}
</style>
</head>

<body>

<!-- Navbar -->
<nav>
    <h1>Govt Portal</h1>
    <ul>
        <li><a href="index1.php">Home</a></li>
        <li><a href="register.php">Apply</a></li>
        <li><a href="contact.php">Contact</a></li>
    </ul>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div>
        <h2>Welcome to Govt Job Portal</h2>
        <p>Find latest government jobs and apply easily</p>
        <button>Explore Jobs</button>
    </div>
</section>

<!-- Jobs Section -->
<section class="jobs">
    <h2>Latest Job Categories</h2>
    
    <div class="job-container">
        
        <div class="job-card">
            <h3>Railway Jobs</h3>
            <p>Apply for latest railway jobs</p>
            <button>Apply</button>
        </div>

        <div class="job-card">
            <h3>Bank Jobs</h3>
            <p>Latest banking vacancies</p>
            <button>Apply</button>
        </div>

        <div class="job-card">
            <h3>SSC Jobs</h3>
            <p>Staff Selection Commission jobs</p>
            <button>Apply</button>
        </div>

    </div>
</section>

<!-- Footer -->
<footer>
    <p>© 2026 Govt Job Portal | All Rights Reserved</p>
</footer>

</body>
</html>