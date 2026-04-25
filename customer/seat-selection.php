<?php
require_once '../includes/header.php';
requireCustomer();

$show_id = isset($_GET['show_id']) ? $_GET['show_id'] : 0;
$show = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT s.*, m.title FROM shows s
     JOIN movies m ON s.movie_id = m.id
     WHERE s.id = $show_id AND s.status = 'active'"));
if (!$show) redirect('movies.php');
?>

<link href="../assets/css/customer.css" rel="stylesheet">

<div class="row">
    <!-- Seat Map -->
    <div class="col-md-8 mb-4">
        <div class="selection-card">
            <h5 style="text-align:center;">
                <i class="fas fa-chair"></i> Select Your Seats
            </h5>

            <div class="screen-area">
                <div class="screen-label">Screen</div>
                <div class="screen-bar"></div>
            </div>

            <div class="seat-map" id="seatMap">
                <div style="text-align:center; padding:20px;">
                    <div class="spinner-border text-danger spinner-border-sm"></div>
                    <p style="font-size:0.85rem; color:var(--text-light); margin-top:8px;">Loading seats...</p>
                </div>
            </div>

            <div class="seat-legend">
                <div class="legend-item">
                    <div class="legend-box" style="background:#27ae60;"></div>
                    Normal
                </div>
                <div class="legend-item">
                    <div class="legend-box" style="background:#2980b9;"></div>
                    Premium
                </div>
                <div class="legend-item">
                    <div class="legend-box" style="background:#e67e22;"></div>
                    VIP
                </div>
                <div class="legend-item">
                    <div class="legend-box" style="background:#bdc3c7;"></div>
                    Booked
                </div>
                <div class="legend-item">
                    <div class="legend-box" style="background:#e74c3c;"></div>
                    Selected
                </div>
            </div>
        </div>
    </div>

    <!-- Summary -->
    <div class="col-md-4">
        <div class="booking-summary">
            <h5><i class="fas fa-receipt"></i> Booking Summary</h5>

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
            <div class="summary-row">
                <span>Seats</span>
                <strong id="selectedSeatsDisplay">None</strong>
            </div>

            <div class="summary-total">
                <span>Total</span>
                <span id="totalAmount">Rs. 0</span>
            </div>

            <form id="bookingForm" method="POST" action="payment.php">
                <input type="hidden" name="show_id" value="<?php echo $show_id; ?>">
                <input type="hidden" name="selected_seats" id="selectedSeatsInput" value="">
                <input type="hidden" name="total_amount" id="totalAmountInput" value="0">
                <button type="submit" class="btn btn-danger w-100 mt-3" id="proceedBtn" disabled>
                    <i class="fas fa-arrow-right"></i> Proceed to Payment
                </button>
            </form>
        </div>
    </div>
</div>

<script>
let showId = <?php echo $show_id; ?>;
let selectedSeats = [];

fetch('../api/get-seats.php?show_id=' + showId)
    .then(r => r.json())
    .then(data => renderSeats(data));

function renderSeats(seats) {
    let seatMap = document.getElementById('seatMap');
    let html = '';
    let currentRow = '';

    seats.forEach(seat => {
        if (seat.row_name !== currentRow) {
            if (currentRow !== '') html += '</div>';
            currentRow = seat.row_name;
            html += '<div class="seat-row"><span class="row-label">' + seat.row_name + '</span>';
        }

        if (seat.is_booked) {
            html += `<div class="seat seat-booked">${seat.seat_number}</div>`;
        } else {
            let cls = 'seat seat-' + seat.category.toLowerCase();
            html += `<div class="${cls}"
                onclick="toggleSeat(this, ${seat.id}, '${seat.row_name}${seat.seat_number}', ${seat.price})"
                >${seat.seat_number}</div>`;
        }
    });
    html += '</div>';
    seatMap.innerHTML = html;
}

function toggleSeat(el, seatId, seatName, price) {
    let index = selectedSeats.findIndex(s => s.id === seatId);

    if (index > -1) {
        selectedSeats.splice(index, 1);
        el.classList.remove('seat-selected');
    } else {
        if (selectedSeats.length >= 10) {
            alert('Maximum 10 seats allowed!');
            return;
        }
        selectedSeats.push({ id: seatId, name: seatName, price: price });
        el.classList.add('seat-selected');
    }
    updateSummary();
}

function updateSummary() {
    let seatsDisplay = document.getElementById('selectedSeatsDisplay');
    let totalDisplay = document.getElementById('totalAmount');
    let seatsInput = document.getElementById('selectedSeatsInput');
    let amountInput = document.getElementById('totalAmountInput');
    let proceedBtn = document.getElementById('proceedBtn');

    if (selectedSeats.length === 0) {
        seatsDisplay.textContent = 'None';
        totalDisplay.textContent = 'Rs. 0';
        seatsInput.value = '';
        amountInput.value = 0;
        proceedBtn.disabled = true;
        return;
    }

    seatsDisplay.textContent = selectedSeats.map(s => s.name).join(', ');
    let total = selectedSeats.reduce((sum, s) => sum + s.price, 0);
    totalDisplay.textContent = 'Rs. ' + total.toLocaleString();
    seatsInput.value = selectedSeats.map(s => s.id).join(',');
    amountInput.value = total;
    proceedBtn.disabled = false;
}
</script>

<?php require_once '../includes/footer.php'; ?>