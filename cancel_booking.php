<?php
session_start();
include("includes/db.php");

/* =========================
   LOGIN CHECK
========================= */
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* =========================
   CANCEL BOOKING
========================= */
if(isset($_GET['booking_id'])){

    $booking_id = intval($_GET['booking_id']);

    /* GET USER BOOKING */
    $query = mysqli_query($conn,"
        SELECT * FROM bookings
        WHERE booking_id='$booking_id'
        AND user_id='$user_id'
        LIMIT 1
    ");

    $booking = mysqli_fetch_assoc($query);

    if($booking){

        $pg_id = $booking['pg_id'];

        /* ALREADY CANCELLED CHECK */
        if($booking['booking_status'] != 'Cancelled'){

            /* CANCEL BOOKING */
            mysqli_query($conn,"
                UPDATE bookings
                SET booking_status='Cancelled'
                WHERE booking_id='$booking_id'
            ");

            /* GET PAYMENT DETAILS */
            $payment_query = mysqli_query($conn,"
                SELECT * FROM payments
                WHERE booking_id='$booking_id'
                LIMIT 1
            ");

            $payment = mysqli_fetch_assoc($payment_query);

            if($payment){

                /* ===================================
                   CASE 1: USER PAID -> GIVE REFUND
                =================================== */
                if($payment['payment_status'] == 'Completed'){

                    $amount = $payment['amount'];

                    mysqli_query($conn,"
                        UPDATE payments
                        SET payment_status='Refunded',
                            refund_amount='$amount',
                            refund_status='Refunded'
                        WHERE booking_id='$booking_id'
                    ");

                    /* Increase room only if paid booking was confirmed */
                    mysqli_query($conn,"
                        UPDATE pg_listings
                        SET available_rooms = available_rooms + 1
                        WHERE pg_id='$pg_id'
                    ");

                }

                /* ===================================
                   CASE 2: USER DID NOT PAY
                   NO REFUND
                =================================== */
                else{

                    mysqli_query($conn,"
                        UPDATE payments
                        SET refund_amount='0',
                            refund_status=NULL
                        WHERE booking_id='$booking_id'
                    ");

                    /* No room increase needed because room wasn't reduced yet */
                }

            }

        }

    }

}

header("Location: my_bookings.php");
exit();
?>