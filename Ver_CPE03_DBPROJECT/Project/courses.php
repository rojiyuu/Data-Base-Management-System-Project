<?php

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses</title>
    <link rel="stylesheet" href="stylesheets.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
    <header class="header">
   
        <section class="flex">
     
           <a href="" class="logo">StudyHall</a>
     
           <form action="search.html" method="post" class="search">
              <input type="text" name="search_box" required placeholder="search" maxlength="100">
              <button type="submit"  class='bx bx-search'></button>
           </form>
    <!-- Icons for menu, search, user profile, and settings -->
           <div class="icons">
              <div id="menu-btn"  class='bx bx-menu' ></div>
              <div id="search-btn" class='bx bx-search'></div>
              <div id="user-btn"  class='bx bx-user' ></div>
              <div id="toggle-btn" class='bx bxs-cog' ></div>
           </div>
     
           <div class="profile">
           <h3 class="name">Welcome <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest'; ?></h3>
              <p class="role">Student</p>
              <a href="profile.php" class="btn">View Profile</a>
              </div>
           </div>
     
        </section>
     
     </header>   
   
     <!-- Sidebar -->
     <div class="side-bar">
     
     <div id="close-btn">
        <i class="fas fa-times"></i>
     </div>
  
     <div class="profile">
               <h3 class="name">Welcome <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest'; ?></h3>
               <p class="role">Student</p>
               <a href="profile.php" class="btn">View Profile</a>
</div>
   
      <nav class="navbar">
         <a href="home.php"><span>Home</span></a>
         <a href="courses.php"><span>Courses</span></a>
         <a href="resources.php">Resources</span></a>
         <a href="logout.php"><button class="navbar">Logout</button></a>

      </nav>
   
   </div>
<body>
    <!-- Main content of courses -->
    <section class="courses">
    
      <h1 class="heading"> Courses</h1>
      <div class="wrapper">
          <div class="box">
              <i class='bx bx-math'></i>
              <h2>Discrete Mathematics</h2>
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit..</p>
              <a href="resources.php" class="btn">View Course</a>
          </div>

       <div class="box">
          <i class='bx bxl-java'></i>
          <h2>Programming and Logic Design</h2>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
           <a href="resources.php" class="btn">View Course</a>
       </div>
       

      <div class="box">
          <i class='bx bxl-postgresql'></i>
          <h2>Database Management System</h2>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
          <a href="resources.php" class="btn">View Course</a>

           </div>

      <div class="box">
          <i class='bx bx-selection'></i>
          <h2>EEN01A</h2>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. </p>
          <a href="resources.php" class="btn">View Course</a>
          </div>


      <div class="box">
          <i class='bx bx-math'></i>
           <h2>Differential Equations</h2>
           <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. </p>
              <a href="resources.php" class="btn">View Course</a>
          </div>
       <div class="box">
          <i class='bx bxl-meta'></i>
          <h2>Ethics</h2>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. </p>
           <a href="resources.php" class="btn">View Course</a>
          
          </div>

      <div class="box">
           <i class='bx bx-history'></i>
          <h2>Life and Story of Rizal</h2>
          <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. </p>
          <a href="resources.php" class="btn">View Course</a>

          </div>
      </div>

      
  </section>
</body>
</html>



</body>
</html>