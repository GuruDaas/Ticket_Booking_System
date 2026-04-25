<?php
require_once '../includes/header.php';
requireCustomer();

if ($_SERVER['REQUEST_METHOD'] != 'POST' ||
    empty($_POST['show_id']) ||
    empty($_POST['selected_seats']) ||
    empty($_POST['total_amount'])) {
    redirect('movies.php');
}

$show_id = $_POST['show_id'];
$selected_seats = $_POST['selected_seats'];
$total_amount = $_POST['total_amount'];

$show = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT s.*, m.title FROM shows s
     JOIN movies m ON s.movie_id = m.id WHERE s.id = $show_id"));

$seat_ids = explode(',', $selected_seats);
$seats_info = [];
foreach ($seat_ids as $sid) {
    $seat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM seats WHERE id = $sid"));
    if ($seat) $seats_info[] = $seat;
}
?>

<link href="../assets/css/customer.css" rel="stylesheet">

<!-- Processing -->
<div class="processing-overlay" id="processingOverlay">
    <div class="spinner-border"></div>
    <h4>Processing Payment...</h4>
    <p>Please wait, do not close this page</p>
</div>

<div class="row">
    <!-- Payment Form -->
    <div class="col-md-7 mb-4">
        <div class="payment-section">
            <h4><i class="fas fa-credit-card"></i> Payment</h4>

            <!-- Methods -->
            <h6>Select Payment Method</h6>
            <div class="row mb-4">
                <div class="col-md-3 col-6 mb-2">
                    <div class="method-card active" onclick="selectMethod(this, 'Credit Card')">
                        <i class="fas fa-credit-card"></i>
                        <p>Credit Card</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-2">
                    <div class="method-card" onclick="selectMethod(this, 'Debit Card')">
                        <i class="fas fa-credit-card"></i>
                        <p>Debit Card</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-2">
                    <div class="method-card" onclick="selectMethod(this, 'Easypaisa')">
                        <i class="fas fa-mobile-alt"></i>
                        <p>Easypaisa</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-2">
                    <div class="method-card" onclick="selectMethod(this, 'JazzCash')">
                        <i class="fas fa-mobile-alt"></i>
                        <p>JazzCash</p>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form id="paymentForm" onsubmit="processPayment(event)">
                <input type="hidden" name="show_id" value="<?php echo $show_id; ?>">
                <input type="hidden" name="selected_seats" value="<?php echo $selected_seats; ?>">
                <input type="hidden" name="total_amount" value="<?php echo $total_amount; ?>">
                <input type="hidden" name="payment_method" id="paymentMethod" value="Credit Card">

                <div id="cardFields" class="payment-fields">
                    <div class="mb-3">
                        <label class="form-label">Card Number</label>
                        <input type="text" class="form-control" id="cardNumber"
                            placeholder="1234 5678 9012 3456" maxlength="19" required>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Expiry</label>
                            <input type="text" class="form-control" id="expiryDate"
                                placeholder="MM/YY" maxlength="5" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">CVV</label>
                            <input type="text" class="form-control" id="cvv"
                                placeholder="123" maxlength="3" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Card Holder</label>
                            <input type="text" class="form-control" id="cardHolder"
                                placeholder="Full Name" required>
                        </div>
                    </div>
                </div>

                <div id="mobileFields" class="payment-fields" style="display:none;">
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" class="form-control" id="phoneNumber"
                            placeholder="03XX-XXXXXXX" maxlength="12">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">OTP Code</label>
                        <input type="text" class="form-control" id="otpCode"
                            placeholder="Enter 6 digit OTP" maxlength="6">
                        <small style="color:var(--text-light); font-size:0.78rem;">
                            <i class="fas fa-info-circle"></i> Enter any 6 digits (dummy)
                        </small>
                    </div>
                </div>

                <button type="submit" class="btn btn-danger btn-lg w-100 mt-2">
                    <i class="fas fa-lock"></i> Pay Rs. <?php echo number_format($total_amount); ?>
                </button>
            </form>
        </div>
    </div>

    <!-- Summary -->
    <div class="col-md-5">
        <div class="booking-summary">
            <h5><i class="fas fa-receipt"></i> Order Summary</h5>

            <div class="summary-row">
                <span>Movie</span>
                <strong><?php echo $show['title']; ?></strong>
            </div>
            <div class="summary-row">
                <span>Date</span>
                <strong><?php echo date('d M Y', strtotime($show['show_date'])); ?></strong>
            </div>
            <div class="summary-row">
                <span>Time</span>
                <strong><?php echo $show['show_time']; ?></strong>
            </div>

            <div style="border-top:1px solid var(--border); margin:10px 0; padding-top:10px;">
                <div style="font-size:0.82rem; font-weight:600; margin-bottom:5px; color:var(--text);">
                    Seats:
                </div>
                <?php foreach ($seats_info as $seat): ?>
                <div class="summary-row">
                    <span><?php echo $seat['row_name'] . $seat['seat_number']; ?>
                        (<?php echo $seat['category']; ?>)</span>
                    <strong>Rs. <?php echo number_format($seat['price']); ?></strong>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="summary-total">
                <span>Total</span>
                <span>Rs. <?php echo number_format($total_amount); ?></span>
            </div>
        </div>
    </div>
</div>

<script>
function selectMethod(el, method) {
    document.querySelectorAll('.method-card').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('paymentMethod').value = method;

    if (method === 'Easypaisa' || method === 'JazzCash') {
        document.getElementById('cardFields').style.display = 'none';
        document.getElementById('mobileFields').style.display = 'block';
    } else {
        document.getElementById('cardFields').style.display = 'block';
        document.getElementById('mobileFields').style.display = 'none';
    }
}

function processPayment(e) {
    e.preventDefault();
    let method = document.getElementById('paymentMethod').value;

    if (method === 'Credit Card' || method === 'Debit Card') {
        let cardNum = document.getElementById('cardNumber').value.replace(/\s/g, '');
        let cvv = document.getElementById('cvv').value;
        if (cardNum.length < 16) { alert('Enter valid 16 digit card number!'); return; }
        if (cvv.length < 3) { alert('Enter valid 3 digit CVV!'); return; }
        if (cardNum === '0000000000000000') { alert('Payment Failed! Try again.'); return; }
    } else {
        let phone = document.getElementById('phoneNumber').value;
        let otp = document.getElementById('otpCode').value;
        if (phone.length < 11) { alert('Enter valid phone number!'); return; }
        if (otp.length < 6) { alert('Enter 6 digit OTP!'); return; }
    }

    document.getElementById('processingOverlay').classList.add('show');

    setTimeout(() => {
        let formData = new FormData(document.getElementById('paymentForm'));
        fetch('../api/process-payment.php', { method: 'POST', body: formData })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'booking-confirm.php?booking_id=' + data.booking_id;
                } else {
                    document.getElementById('processingOverlay').classList.remove('show');
                    alert(data.message || 'Payment failed!');
                }
            })
            .catch(() => {
                document.getElementById('processingOverlay').classList.remove('show');
                alert('Something went wrong!');
            });
    }, 2500);
}

document.getElementById('cardNumber').addEventListener('input', function(e) {
    let v = e.target.value.replace(/\s/g, '').replace(/\D/g, '');
    let f = v.match(/.{1,4}/g);
    e.target.value = f ? f.join(' ') : '';
});

document.getElementById('expiryDate').addEventListener('input', function(e) {
    let v = e.target.value.replace(/\D/g, '');
    if (v.length >= 2) v = v.substring(0,2) + '/' + v.substring(2);
    e.target.value = v;
});
</script>

<?php require_once '../includes/footer.php'; ?>