<?php 
session_start();
include 'config/db.php'; 

// সেশন ভেরিফিকেশন
if(!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

$uid = $_SESSION['user_id'];

// নোট ডিলিট করার লজিক
if(isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $conn->query("DELETE FROM notes WHERE id = $delete_id AND user_id = $uid");
    header("Location: notes.php");
}

include 'includes/header.php'; 
?>

<div class="d-flex" id="wrapper">
    <!-- সাইডবার ইনক্লুড -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- মেইন কন্টেন্ট -->
    <div id="page-content-wrapper" class="w-100">
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4">
            <button class="btn btn-primary btn-sm" id="menu-toggle"><i class="fas fa-bars"></i></button>
            <div class="ml-auto font-weight-bold text-primary">
                <i class="fas fa-sticky-note mr-2"></i> My Personal Notes
            </div>
        </nav>

        <div class="container-fluid p-4">
            <div class="row">
                <!-- নোট ইনপুট সেকশন -->
                <div class="col-md-4 mb-4">
                    <div class="card shadow border-0">
                        <div class="card-body">
                            <h6 class="font-weight-bold mb-3">Add New Note</h6>
                            <form action="actions/save_note.php" method="POST">
                                <textarea name="note_content" class="form-control mb-3" rows="5" placeholder="Write something important..." required></textarea>
                                <button type="submit" class="btn btn-primary btn-block shadow-sm">Save Note</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- নোট ডিসপ্লে সেকশন -->
                <div class="col-md-8">
                    <div class="row">
                        <?php 
                        // ডাটাবেস থেকে নোটগুলো আনা (নোটস টেবিলের নাম 'notes' ধরে নেওয়া হয়েছে)
                        $notes = $conn->query("SELECT * FROM notes WHERE user_id = $uid ORDER BY created_at DESC");
                        
                        if($notes->num_rows > 0) {
                            while($note = $notes->fetch_assoc()) {
                        ?>
                            <div class="col-md-6 mb-3">
                                <div class="card shadow-sm border-0 h-100" style="border-left: 4px solid #ffc107 !important;">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted"><i class="far fa-clock"></i> <?php echo date('M d, Y', strtotime($note['created_at'])); ?></small>
                                            <a href="notes.php?delete_id=<?php echo $note['id']; ?>" class="text-danger" onclick="return confirm('Delete this note?')"><i class="fas fa-trash-alt"></i></a>
                                        </div>
                                        <p class="mt-2 mb-0 text-dark" style="white-space: pre-wrap;"><?php echo htmlspecialchars($note['content']); ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php 
                            }
                        } else {
                            echo '<div class="col-12 text-center mt-5"><img src="https://via.placeholder.com/150?text=Empty" class="mb-3 opacity-50"><p class="text-muted">No notes found. Start writing!</p></div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $("#menu-toggle").click(function(e) {
        e.preventDefault();
        $("#wrapper").toggleClass("toggled");
    });
</script>

<?php include 'includes/footer.php'; ?>