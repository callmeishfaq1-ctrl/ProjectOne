<?php
include"connection.php";
if (isset($_POST['btnadd'])) {

	$name=$_POST['txtname'];
	$email=$_POST['txtemail'];
	$password=$_POST['txtpassword'];
	$gender=$_POST['rdgender'];
	$image=rand(0,999).$_FILES['txtimage']['name'];

	$query="insert into tbl_students (std_name,std_email,std_password,std_gender,std_image) values('$name','$email','$password','$gender','$image')";
	$rs=mysqli_query($conn,$query);
  copy($_FILES['txtimage']['tmp_name'], "photo/".$image);

	if($rs==1)
	{
		echo "Data Insert Successfully";
	}else
	{
		echo"sorry";
	}
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>

</head>

<body>
<form name="frmadd" id="frmadd" action="" method="post" enctype="multipart/form-data">

<table width="85%" height="133" border="1">
  <tr>
    <th colspan="2" align="left" bgcolor="#0000FF" scope="col"><p>Add Student</p></th>
  </tr>
  <tr>
    <td width="43%">Name </td>
    <td width="57%"><input type="text" name="txtname" id="txtname" /></td> 
  </tr>
  <tr>
    <td>Email</td>
    <td><input type="text" name="txtemail" id="txtemail" /></td>
  </tr>
  <tr>
    <td>Password</td>
    <td><input type="password" name="txtpassword" id="txtpassword" /></td>
  </tr>
  <tr>
    <td>Gender</td>
    <td>Male 
    <input type="radio" name="rdgender" id="radio" value="Male" />
    Female 
    <input type="radio" name="rdgender" id="radio2" value="Female" /></td>
  </tr>
   <tr>
    <td>Image</td>
    <td><input type="file" name="txtimage" id="txtimage" /></td>
  </tr>
  <tr>
    <td colspan="2" align="center"><input type="submit" name="btnadd" id="btnadd" value="Add Now"  /></td>
   
  </tr>
</table>

</form>
<p><a href="stddetails.php">View Student Detail</a></p>
</body>
</html>
<div class="bz-middle-area">
                <div class="container container-full-1">
                    <div class="row align-items-center">
                        <div class="col-xl-2 col-lg-2 col-md-6 col-4">
                            <div class="bz-middle-logo">
                                <a href="index.html"><img src="assets/img/logo/logo.png" alt="img"></a>
                            </div>
                        </div>
                        <div class="col-xl-8 col-lg-8 col-md-7 d-none d-lg-block">
                            <div class="bz-middle-wrap">
                                <div class="bz-middle-wrap-bar">
                                    <a href="#0" class="side-toggle"><i class="far fa-bars"></i></a>
                                </div>
                                <div class="bz-middle-wrap-form-search">
                 <form action="#" style="display:flex; width:350px; background:#f0f0f0; padding:5px; border-radius:30px;">
                       <input type="search" placeholder="I'm shopping for..." 
                               style="flex:1; border:none; background:transparent; padding:10px 15px; outline:none;">
        
                            <button type="submit" style="border:none; background:transparent; cursor:pointer; padding-right:10px;">
                                 <i class="far fa-search"></i>
                                   </button>
                                  </form>
                           </div>

                                <!-- <div class="bz-middle-wrap-form-search">
                                        <form action="#">
                                            <input type="search" placeholder="I'm shopping for..." >
                                            <button type="submit"><i class="far fa-search"></i></button>
                                        </form>
                                    </div> -->
                                <!-- <div class="bz-middle-wrap-form">
                                    <div class="bz-middle-wrap-form-caregories">
                                        <ul>
                                            <li><a href="#0" class="bz-cat-click" id="bz-cat-click"><span class="bz-search-all-cat">All Categories</span> <i class="far fa-angle-down"></i></a>
                                            </li>
                                        </ul>
                                        <div class="bz-category-wrapper">
                                            <div class="bz-cat-item">
                                                <input type="radio" class="cat-filter" name="cat-filter" id="fashion" value="Fashion">
                                                <label for="fashion">
                                                    <span class="bz-cat-upper-text">
                                                        <span class="bz-cat-number">01</span>Fashion
                                                    </span>
                                                    <span class="bz-cat-img" data-background="assets/img/apps/cat1.png"></span>
                                                </label>
                                            </div>
                                            <div class="bz-cat-item">
                                                <input type="radio" name="cat-filter"  class="cat-filter" id="furniture" value="Furniture">
                                                <label for="furniture">
                                                    <span class="bz-cat-upper-text">
                                                        <span class="bz-cat-number">02</span>Women
                                                    </span>
                                                    <span class="bz-cat-img" data-background="assets/img/apps/cat1.png"></span>
                                                </label>
                                            </div>
                                            <div class="bz-cat-item">
                                                <input type="radio" name="cat-filter"  class="cat-filter" id="grocery" value="Grocery">
                                                <label for="grocery">
                                                    <span class="bz-cat-upper-text">
                                                        <span class="bz-cat-number">03</span>Men
                                                    </span>
                                                    <span class="bz-cat-img" data-background="assets/img/apps/cat1.png"></span>
                                                </label>
                                            </div>
                                             <div class="bz-cat-item">
                                                <input type="radio" name="cat-filter"  class="cat-filter" id="electronics" value="Electronics">
                                                <label for="electronics">
                                                    <span class="bz-cat-upper-text">
                                                        <span class="bz-cat-number">04</span>Child
                                                    </span>
                                                    <span class="bz-cat-img" data-background="assets/img/apps/cat1.png"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div> -->
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-2 col-md-6 col-8" style="display:flex; align-items:center; justify-content:center; gap:15px;"  >
                            <div class="bz-middle-right text-end" style="display:flex; align-items:center; gap:15px;">
                                <a class="bz-middle-right-link" href="{{route('wishlist')}}"><i class="fal fa-heart"></i><span>0</span>
                                </a>
                                <a class="bz-middle-right-link" href="{{route('cart')}}"><i class="fal fa-shopping-cart"></i><span>0</span></a>
                                <div class="bz-user-wrapper d-inline-block">
                                    <a class="bz-middle-right-link bz-user" href="#0"><i class="fal fa-user"></i></a>
                                    <div class="bz-user-dropdown">
                                        <a href="{{route('signup')}}">Login</a>
                                        <a href="#0">Logout</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>