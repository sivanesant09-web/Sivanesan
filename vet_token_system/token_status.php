<?php include 'includes/header.php'; ?>
<?php require 'db/config.php'; ?>

<div class="container">
    <div class="text-center mb-5">
        <h2 class="display-6"><i class="fas fa-tv"></i> Live Token Status</h2>
        <p class="text-muted">Real-time updates of the outpatient queue.</p>
    </div>

    <!-- Filter by Doctor (Optional, for now show all active queues) -->
    
    <div class="row" id="live-queue">
        <!-- Queue content will be refreshed/loaded here via PHP initially, 
             for "Live" feel we can use simple Meta Refresh or JS polling. 
             Let's use simple PHP query for now, and maybe a JS auto-reload snippet. -->
        
        <?php
        // Get unique doctors who have active tokens today
        $today = date('Y-m-d');
        $sql_docs = "SELECT DISTINCT d.doctor_id, d.name, d.specialization FROM tokens t 
                     JOIN doctors d ON t.doctor_id = d.doctor_id 
                     WHERE t.visit_date = '$today' AND t.status IN ('In Progress', 'Waiting')";
        $res_docs = $conn->query($sql_docs);
        
        if ($res_docs && $res_docs->num_rows > 0) {
            while ($doc = $res_docs->fetch_assoc()) {
                $doc_id = $doc['doctor_id'];
                
                // Get Current Token (In Progress)
                $sql_current = "SELECT token_number FROM tokens WHERE doctor_id = $doc_id AND visit_date = '$today' AND status = 'In Progress' LIMIT 1";
                $res_curr = $conn->query($sql_current);
                $curr_token = ($res_curr->num_rows > 0) ? $res_curr->fetch_assoc()['token_number'] : '--';
                
                // Get Next 3 Waiting
                $sql_wait = "SELECT token_number FROM tokens WHERE doctor_id = $doc_id AND visit_date = '$today' AND status = 'Waiting' ORDER BY token_number ASC LIMIT 3";
                $res_wait = $conn->query($sql_wait);
                $waiting_tokens = [];
                while ($w = $res_wait->fetch_assoc()) {
                    $waiting_tokens[] = $w['token_number'];
                }
                ?>
                
                <div class="col-md-6 mb-4">
                    <div class="card shadow border-0">
                        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><?php echo htmlspecialchars($doc['name']); ?></h5>
                            <span class="badge bg-secondary"><?php echo htmlspecialchars($doc['specialization']); ?></span>
                        </div>
                        <div class="card-body text-center">
                            <h6 class="text-muted text-uppercase small">Current Token</h6>
                            <div class="display-1 fw-bold text-success mb-3">
                                <?php echo $curr_token; ?>
                            </div>
                            
                            <?php if (!empty($waiting_tokens)): ?>
                                <hr>
                                <h6 class="text-muted text-uppercase small">Next in Queue</h6>
                                <div class="d-flex justify-content-center gap-3">
                                    <?php foreach ($waiting_tokens as $t): ?>
                                        <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center shadow-sm" style="width: 50px; height: 50px; font-weight: bold;">
                                            <?php echo $t; ?>
                                        </div>
                                    <?php endforeach; ?>
                                    <?php if(count($waiting_tokens) == 3): ?>
                                        <div class="d-flex align-items-end text-muted">...</div>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <p class="text-muted mt-3">No pending tokens.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <?php
            }
        } else {
            echo '<div class="col-12 text-center text-muted py-5"><h4>No active queues for today.</h4></div>';
        }
        ?>
    </div>
</div>

<script>
    // Simple auto-refresh every 30 seconds
    setTimeout(function(){
       window.location.reload(1);
    }, 30000);
</script>

<?php include 'includes/footer.php'; ?>
