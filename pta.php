<?php
session_start();
include('includes/header.php');

// Database connection
$connection = mysqli_connect("localhost", "root", "", "college_website");

// Fetch PTA records
$query = "SELECT * FROM pta";
$query_run = mysqli_query($connection, $query);
?>

<div class="container mt-5">
    <!-- Page Header -->
    <div class="text-center mb-5">
        <h1 class="display-4" style="color: #004953;">Parent-Teacher Association (PTA)</h1>
        <p style="font-size: 1.5rem; color: #555;">Building strong partnerships between parents and teachers for a brighter future.</p>
    </div>

    <!-- PTA Details -->
    <div class="row">
        <?php
        if (mysqli_num_rows($query_run) > 0) {
            while ($row = mysqli_fetch_assoc($query_run)) {
        ?>
        <div class="col-md-12 mb-4">
            <!-- PTA Card -->
            <div class="card" style="background-color: #fff; border-radius: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                <div class="card-body" style="padding: 20px;">
                    <h5 class="card-title" style="color: #004953; font-size: 28px;"><?php echo $row['heading']; ?></h5>
                    <p class="card-text" style="color: #555; text-align: justify;"><?php echo nl2br($row['event']); ?></p>
                    <h6 style="color: #004953; margin-top: 20px;">PTA Members:</h6>
                    <ul style="list-style-type: circle; padding-left: 20px; color: #555;">
                        <?php
                        $members = explode("\n", $row['members']);
                        foreach ($members as $member) {
                            echo "<li>" . htmlspecialchars($member) . "</li>";
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
        <?php
            }
        } else {
            echo "<div class='col-12 text-center'><p class='text-muted'>No PTA records found.</p></div>";
        }
        ?>
    </div>
</div>

<?php
include('includes/footer.php');
?>
