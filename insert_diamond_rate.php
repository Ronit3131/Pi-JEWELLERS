<?php
include('includes/db.php');
\ = mysqli_query(\, \"SELECT * FROM metal_rates WHERE metal_type='diamond'\");
if(mysqli_num_rows(\) == 0){
    mysqli_query(\, \"INSERT INTO metal_rates (metal_type, rate_per_gram) VALUES ('diamond', 60000)\");
    echo 'Inserted diamond into metal_rates.\\n';
} else {
    echo 'Diamond already in metal_rates.\\n';
}
