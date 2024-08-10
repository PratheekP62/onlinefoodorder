<?php include('partials/menu.php'); ?>


    <!--Main Content section starts-->
    <div class="main-content" >
    
        <div class="wrapper">
            <h1>Manage Admin</h1>

            <br/> <br/>


            <?php 
               

               if(isset($_SESSION['add']))
               {
                 echo  $_SESSION['add'];
               }
               unset($_SESSION['add']);  //Removing Session Message<?php  ?

                if(isset($_SESSION['delete']))
                {
                    echo $_SESSION['delete'];
                    unset($_SESSION['delete']);
                }

                if(isset($_SESSION['update']))
                {
                    echo $_SESSION['update'];
                    unset($_SESSION['update']);
                }

                if(isset($_SESSION['user-not-found']))
                {
                    echo $_SESSION['user-not-found'];
                    unset($_SESSION['user-not-found']);
                }



            ?>

                        </br></br>
                        </br></br>


            <!--Button to add admin -->

            <a href="add-admin.php" class="btn-primary">Add Admin</a>
            <br/> <br/> <br/>


            <table class="tbl-full" >
                <tr>
                    <th>S No</th>
                    <th>Full Name</th>
                    <th>User name</th>
                    <th>Action</th>
                </tr>
                    <?php


                        // quarry to get all the admin 
                        $sql="SELECT * FROM tbl_admin";
                        //Executing
                        $res=mysqli_query($conn,$sql);
                        //check whether the querry executed or not
                        if($res==TRUE)
                        {
                            //Count Rows to check whether we have data in database
                            $count=mysqli_num_rows($res);
                            //Check the number of rows if $rows is graeter than zero we have data in data base else we dont have data in database
                            $sn=1;

                            if($count>0)
                            {
                                //we have data in database
                                while($rows=mysqli_fetch_assoc($res))
                                {
                                    //while loop to get all the datatbase from database

                                    //get individual data
                                    $id = $rows['id'];
                                    $full_name=$rows['full_name'];
                                    $username=$rows['username'];
                                    //Displayvalues in our table

                                    ?> 
                                        <tr>
                                            <td><?php echo $id;?></td>
                                            <td><?php echo $full_name; ?></td>
                                            <td><?php echo $username;?></td>
                                            <td>
                                                <a href="<?php echo SITEURL; ?>\onlinefoodorder\admin\update-password.php?id=<?php echo $id; ?>" class="btn-primary">Change Password</a>
                                                <a href="<?php echo SITEURL; ?>\onlinefoodorder\admin\update-admin.php?id=<?php echo $id; ?>" class="btn-secondary">Update Admin</a> 
                                                <a href="<?php echo SITEURL; ?>\onlinefoodorder\admin\delete-admins.php?id=<?php echo $id; ?>" class="btn-danger">Delete Admin</a> 
                                            </td>
                                        </tr>
                                    <?php
                         
                                }
                            }
                                else
                                {
                                        
                                }
                        }   
                                
                    ?>
            </table>
            
        </div>

    </div>
    <!--Main Content Section Ends -->



    <?php

//check whether submit button clicked orn not
if(isset($_POST['submit']))
{
    $id=$_POST['id'];
    $current_password = md5($_POST['current_password']);
    $new_password = md5($_POST['new_password']);
    $confirm_password = md5($_POST['confirm_password']);


    $sql = "SELECT * FROM tbl_admin WHERE id=$id AND password='$current_password'";
    $res = mysqli_query($conn,$sql);
    if($res==true)
    {
        $count=mysqli_num_rows($res);
        if($count==1)
        {
            echo "User Found";
        }
        else
        {
            $_SERVER['user-not-found'] = "<div class='failed'>User not found</div>";
           header('location:'.SITEURL.'http://localhost/onlinefoodorder/admin/manage-admin.php');
        }
    }







}




?>





   <?php include('partials/footer.php'); ?>