// Main Application Logic
const App = {
    init: function() {
        console.log('Micro-Task System Initialized');
        this.updateTimers();
        setInterval(() => this.updateTimers(), 1000);
    },

    updateTimers: function() {
        const timers = document.querySelectorAll('.timer[data-expiry]');
        timers.forEach(timer => {
            const expiry = new Date(timer.dataset.expiry).getTime();
            const now = new Date().getTime();
            const distance = expiry - now;

            if (distance < 0) {
                timer.innerHTML = "EXPIRED";
                timer.classList.add('expired');
                // Optionally trigger an expiration update to backend if not already done
                return;
            }

            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            timer.innerHTML = `${minutes}m ${seconds}s`;
        });
    }
};

document.addEventListener('DOMContentLoaded', () => {
    App.init();
});
