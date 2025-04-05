document.addEventListener("DOMContentLoaded", function () {
    let countdownMaintenance = new Date("2025-03-31 19:00:00").getTime();

    let countdownTimer = setInterval(function () {
        let now = new Date().getTime();
        let distance = countdownMaintenance - now;

        if (distance < 0) {
            clearInterval(countdownTimer);
            document.getElementById("maintenance_days").innerHTML = "00";
            document.getElementById("maintenance_hours").innerHTML = "00";
            document.getElementById("maintenance_minutes").innerHTML = "00";
            document.getElementById("maintenance_seconds").innerHTML = "00";
        }

        let days = Math.floor(distance / (1000 * 60 * 60 * 24));
        let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        let seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById("maintenance_days").innerHTML = days.toString().padStart(2, "0");
        document.getElementById("maintenance_hours").innerHTML = hours.toString().padStart(2, "0");
        document.getElementById("maintenance_minutes").innerHTML = minutes.toString().padStart(2, "0");
        document.getElementById("maintenance_seconds").innerHTML = seconds.toString().padStart(2, "0");
    }, 1000);
});
