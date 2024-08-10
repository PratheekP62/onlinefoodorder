<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Add Admin</h1>
</br> </br>
        <?php       
                if(isset($_SESSION['add']))  //Checking whether session set or not
                {

                    echo $_SESSION['add'];
                    unset($_SESSION['add']);
                }
        
        ?>

            <form action="" method="POST">

                <table class="tbl-30">
                    <tr>
                        <td>Full Name</td>
                        <td>    <input type="text" name="full_name" placeholder="Enter your name">
                        </td>
                    </tr>

                    <tr> 
                        <td>User name</td>
                            <td>
                                <input type="text" name="username" placeholder="your username">
                            </td>
                    </tr>
                    
                    <tr>
                        <td>Password</td>
                        <td>
                        <input type="password" name="password" placeholder="your password">
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <input type="submit" name="submit" value="Add Admin" class="btn-secondary">
                    </tr>


                </table>



            </form>





    </div>

</div>



<?php include('partials/footer.php'); ?>



<?php 
    //Process the value form and save it in data Base
    //Check whether the button is clicked or not
    if(isset($_POST['submit']))
    {
        //Button clicked 
        //get data from the button
        $full_name=$_POST['full_name'];
        $username=$_POST['username'];
         $password=md5($_POST['password']); //Passsword Encryption with md5

        //SQL Querry to save data into DataBase
        $sql="INSERT INTO tbl_admin SET
            full_name='$full_name',
            username='$username',
            password='$password'
        ";
        //Execute quarry and save data in data base;
        $conn=mysqli_connect('localhost','root','' ) or die(mysqli_error());
        $db_select=mysqli_select_db($conn,'food-order') or die(mysqli_error());

        //Executing the quarry and saving data into database
        $res=mysqli_query($conn,$sql) or die(mysqli_error());

        //Check whether the data is inserted into or not and display approrpiate message
        if($res==TRUE)
        {
            //echo "SUCCESS";
            //Create a session variable for display message;
            $_SESSION['add']="Adin added succcessfully";
            //Redirect page to manage admin
            header("location:".SITEURL.'http://localhost/onlinefoodorder/admin/manage-admin.php');
        }
        else
        {
            //echo "SUCCESS";
            //Create a session variable for display message;
            $_SESSION['add']="Failed to add admin";
            //Redirect page to manage admin
            header("location:".SITEURL.'http://localhost/onlinefoodorder/admin/add-admin.php');
        }



        
    }
    

?>