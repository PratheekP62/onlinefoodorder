<?php include('partials/menu.php'); ?>

    <div class="main-content">
        <div class="wrapper">
            <h1>Update Admin</h1>
            <br/><br/>

            <?php  
                    //1. Get the id of selected admin

                    $id=$_GET['id'];



                    //Create the sql qurry to get the details

                    $sql="SELECT * FROM tbl_admin WHERE id=$id";

                    // Executing the querry
                    $res=mysqli_query($conn,$sql);
                    //Check whether the query executed or not 
                    if($res==true)
                    {
                        // check whether the data available or not
                        $count=mysqli_num_rows($res);
                        //check whether we have admin data or not
                        if($count==1)
                        {
                            //get the details
                            $row=mysqli_fetch_assoc($res);
                            $full_name = $row['full_name'];
                            $username = $row['username'];
                        }
                        else
                        {
                            //Rediect to manage admin
                            header('location:'.SITEURL.'http://localhost/onlinefoodorder/admin/manage-admin.php');
                        }
                    }
                    if(isset($_SESSION['update']))
                    {
                        echo $_SESSION['update'];
                        unset($_SESSION['update']);
                    }

            ?>


            <form action="" method="POST">
                <table class="tbl-30">
                    <tr>
                        <td>Full Name :</td>
                        <td>
                                    <input type="text" name="full_name" value="<?php echo $full_name;    ?>">
                        </td>
                    </tr>

                    <tr>
                        <td>User Name :</td>
                        <td>
                            <input type="text" name="username" value="<?php echo $username;    ?>">
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <input type="hidden" name="id" value="<?php  echo $id;       ?>">
                            <input type="submit" name="submit" value="Update Admin" class="btn-secondary">
                        </td>               
                        
                    </tr>

                

                </table>




            </form>
        </div>
    </div>


<?php
//check whther submit buttion clicked or not
    if(isset($_POST['submit']))
    {
        //echo "Button Clicked ";
        $id = $_POST['id'];
        $full_name = $_POST['full_name'];
        $username = $_POST['username'];
    
        //Create SQL Qurry to update admin
        $sql = "UPDATE tbl_admin SET 
        full_name = '$full_name',
        username = '$username'  WHERE id = $id";

        //Execute the Querry
        $res = mysqli_query($conn,$sql) ;
        //Checking whether the querry excuted successfully or not
        if($res==true)
        {
            //Querry execteed
            $_SESSION['update'] = "<div class='success'>Admin Updated succesfully</div>";
            //Redirect to Manage Admin
            header('location:'.SITEURL.'http://localhost/onlinefoodorder/admin/manage-admin.php');

        }
        else
        {
            //FAiled to update the dmin
             //Querry execteed
             $_SESSION['update'] = "<div class='failed'>AdFAiled to delte the admin</div>";
             //Redirect to Manage Admin
             header('location:'.SITEURL.'http://localhost/onlinefoodorder/admin/manage-admin.php');
        }
    


    }
?>
<?php include('partials/footer.php'); ?>