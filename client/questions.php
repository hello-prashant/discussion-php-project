<div class="container">

    <div class="row">
        <div class="col-8">
            <h1 class="heading">Questions</h1>

            <?php
            include("./common/db.php");

            // Default query: all questions
            $query = "SELECT * FROM questions";

            // Category filter
            if (isset($_GET["c-id"])) {
                $cid = $_GET["c-id"];
                $query = "SELECT * FROM questions WHERE category_id = $cid";
            } 

            // User filter (My Questions)
            else if (isset($_GET["u-id"])) {
                $uid = $_GET["u-id"];
                $query = "SELECT * FROM questions WHERE user_id = $uid";
            } 

            // Latest Questions
            else if (isset($_GET["latest"])) {
                $query = "SELECT * FROM questions ORDER BY id DESC";
            } 

            // Search
            else if (isset($_GET["search"])) {
                $search = $_GET["search"];
                $query = "SELECT * FROM questions WHERE title LIKE '%$search%'";
            }

            // Run query
            $result = $conn->query($query);

            // Display results
            foreach ($result as $row) {
                $title = $row['title'];
                $id = $row['id'];

                echo "<div class='row question-list'>
                        <h4 class='my-question'>
                            <a href='?q-id=$id'>$title</a>";

                // Only show delete link if user is on "My Questions" page
                if (isset($_GET['u-id'])) {
                    echo " <a href='./server/requests.php?delete=$id' style='color:red; margin-left:20px;'>Delete</a>";
                }

                echo "</h4></div>";
            }
            ?>

        </div>

        <div class="col-4">
            <?php include('categorylist.php'); ?>
        </div>

    </div>
</div>
