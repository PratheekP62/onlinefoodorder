<?php
    //include constatns.php file
    include('../config/constraints.php');

        // 1.get the id of the admin to be deleted
        $id = $_GET['id'];
        //Create sql querry to delete admin
        $sql = "DELETE FROM tbl_admin WHERE id=$id";
        //Execute teh querry
        $res=mysqli_query($conn,$sql);

        //Check whether the querry executed successfully or not
        if($res==true)
        {
            //Querry executed successfully and admin deleted successfully
            //echo "Admin deleted succesfully";
            //Create session varible to display messgae
            $_SESSION['delete'] = "<div class='p'> Admin deleted succcesfully.</div>"; 
            //Redirect to manage admin page
            header('location:'.SITEURL.'http://localhost/onlinefoodorder/admin/manage-admin.php');
        }
        else
        {
            //failed to delete the admin
             // echo "Failed to delete admin";
            $_SESSION['delete'] = "<div class='q'> Failed to delete the admin.</div>";
            header('location:'.SITEURL.'http://localhost/onlinefoodorder/admin/manage-admin.php');
        }


        //Redirect to manage page with mesgge with success or filur


?>