<?php
    include("Connection.php");
    session_start();
        $fpid=$_REQUEST['pid'];
        $fuid = $_SESSION['id'];
        $select="select * from bill where fpid=$fpid and fuid=$fuid";
        $r=mysqli_query($conn,$select);
        echo "<ins><em><h1 class='text text-center border-bottom border-top border-danger p-2 border-2'>BILL</h1></em></ins>";
        
        if($result)
        {
            echo "<table class='text-center border-bottom border-danger p-2 border-2'>";
            foreach($result as $r)
            {
                echo "<tr class='border-bottom border-danger'>";
                    echo "<td><h4>BILL NO: $r[billno]</h4>
                        <h6>NAME: $r[user_name]</h6>
                        <h6>MOBILE NUMBER: $r[mobile_no]</h6>
                        <h6>PRODUCT NAME: $r[pname]</h6>
                        <h6>PRODUCT PRICE: $r[price]₹</h6>
                        <h6>PRODUCT QUNTITY: $r[qty]</h6>
                        <h6>ADDRESS: $r[address]</h6></td>";
                echo "</tr>";
            }
        echo "</table></br>";
        // echo "<div class='alert alert-danger'><strong>Product Is Deliverd 📬 Up To 2 days.... CASH ON DELIVERY ONLY</strong></div>";
        }
        else
        {
            echo mysqli_error($conn);
        }

?>