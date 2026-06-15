<div class="content">
    <div class="row">
        <div class="col-sm-4 col-3">
            <h4 class="page-title">Employee List Management</h4>
        </div>
    </div>

    <div class="row doctor-grid" data-aos="fade-up" data-aos-duration="4000">
        <div class="col-12">
            <table class="table table-bordered table-striped w-100 text-center" style="table-layout: fixed;">
                <thead class="bg-primary text-light">
                    <tr>
                        <th>Employee ID</th>
                        <th>Employee Name</th>
                        <th>Date of Birth</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Address</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $mySql = "SELECT 
                                    emp.*, 
                                    rolee.Role_Name
                                  FROM emc_employee AS emp
                                  INNER JOIN ecm_role AS rolee 
                                  ON emp.role_id = rolee.Role_id";

                        $result = mysqli_query($connection, $mySql);

                        if(mysqli_num_rows($result) > 0){
                            while($row = mysqli_fetch_assoc($result)){
                    ?>
                        <tr>
                            <td><?= $row['Emp_id'] ?></td>
                            <td><?= $row['Emp_name'] ?></td>
                            <td><?= $row['DateOfBirth'] ?></td>
                            <td><?= $row['Email'] ?></td>
                            <td><?= $row['Phone'] ?></td>
                            <td><?= $row['Address'] ?></td>
                            <td><?= $row['Role_Name'] ?></td>
                        </tr>
                    <?php
                            }
                        } else {
                            echo '<tr><td colspan="7">No employee records found.</td></tr>';
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="see-all">
                <a class="see-all-btn" href="javascript:void(0);">Load More</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js" integrity="sha512-A7AYk1fGKX6S2SsHywmPkrnzTZHrgiVT7GcQkLGDe2ev0aWb8zejytzS8wjo7PGEXKqJOrjQ4oORtnimIRZBtw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
