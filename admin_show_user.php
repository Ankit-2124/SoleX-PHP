<?php

include 'admin_header.php';
include 'connect1.php';


$query = "SELECT * FROM tbl_user ORDER BY user_id DESC";

$result = mysqli_query($con, $query);


$user = array();

while ($row = mysqli_fetch_assoc($result)) {

    $user[] = $row;
}

?>

<div class="container-fluid mt-4">

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                User List
            </h5>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-success">

                        <tr>

                            <th scope="col">
                                User ID
                            </th>

                            <th scope="col">
                                Username
                            </th>

                            <th scope="col">
                                Password
                            </th>

                            <th scope="col">
                                Email
                            </th>

                            <th scope="col">
                                Mobile No
                            </th>

                            <th scope="col">
                                Address
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php

                        if (!empty($user)) {

                            foreach ($user as $u) {

                        ?>

                                <tr>

                                    <!-- User ID -->

                                    <td>

                                        <?php

                                        echo htmlspecialchars(
                                            $u['user_id']
                                        );

                                        ?>

                                    </td>


                                    <!-- Username -->

                                    <td>

                                        <strong>

                                            <?php

                                            echo htmlspecialchars(
                                                $u['username']
                                            );

                                            ?>

                                        </strong>

                                    </td>


                                    <!-- Password -->

                                    <td>

                                        <span class="badge bg-secondary">
                                            Protected
                                        </span>

                                    </td>


                                    <!-- Email -->

                                    <td>

                                        <?php

                                        echo htmlspecialchars(
                                            $u['email']
                                        );

                                        ?>

                                    </td>


                                    <!-- Mobile -->

                                    <td>

                                        <?php

                                        echo htmlspecialchars(
                                            $u['mobileno']
                                        );

                                        ?>

                                    </td>


                                    <!-- Address -->

                                    <td>

                                        <?php

                                        echo htmlspecialchars(
                                            $u['address']
                                        );

                                        ?>

                                    </td>

                                </tr>

                            <?php

                            }
                        } else {

                            ?>

                            <tr>

                                <td colspan="6"
                                    class="text-center">

                                    <strong>
                                        No Users Found
                                    </strong>

                                </td>
                                

                            </tr>

                        <?php

                        }

                        ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<?php

include 'admin_footer.php';

?>