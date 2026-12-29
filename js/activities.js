// Seconds to hh:mm:ss
function formatTime(totalSeconds) {
    // Calulate number for minutes, hours, seconds
    const hours = Math.floor(totalSeconds/3600);
    const minutes = Math.floor((totalSeconds - hours * 3600)/60);
    const seconds = Math.floor((totalSeconds - hours * 3600 - minutes * 60));
    // Assemble to format
    const time = String(hours).padStart(2, '0') + ':' + String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
    return time;
}
// Makes an existing row work row = where is the progress bar, maxtime = limit of the progress bar, id = id of the activity
function initProgressBar(row, maxtime, id) {
    const button = row.querySelector('button');
    const fill = row.querySelector('.fill');
    const clock = row.querySelector('.clock');
    let startTime = null;
    let timer = null;
    // Call this to update the progress bar
    function update() {
        // Time is seconds from clicking the button
        const elapsed = (Date.now() - startTime) / 1000;
        // Fraction of the progress bar from 0 to 1
        const fraction = Math.min(elapsed / maxtime, 1);
        // Remaining time in seconds
        const remaining = maxtime - Math.floor(elapsed);
        // Creating the progress bar
        fill.style.width = (fraction * 100) + '%';
        // Hue goes from 120 (green) to 0 (red)
        fill.style.backgroundColor = `hsl(${120 * (1 - fraction)}, 80%, 40%)`;
        // If elapsed time hasn't reached the limit
        if (remaining > 0) {
            clock.textContent = formatTime(remaining);
        }
        // Add the + sign if elapsed time is over limit (recalculate to time after limit reached)
        else {
            clock.textContent = '+' + formatTime(-remaining);
            clock.classList.add('over');
        }
    }
    // Call this after clicking the button second time (resets the activity)
    function reset() {
        clock.textContent = formatTime(maxtime);
        clock.classList.remove('over');
        fill.style.width = '0%';
        button.textContent = 'Start';
    }

    // Binding actions to the progress button
    button.addEventListener('click', () => {
        // If starttime is null, the button is pressed for the first time
        if (startTime === null) {
            startTime = Date.now();
            button.textContent = 'Stop';
            update();
            // Call update every 10th of a second
            timer = setInterval(update, 100);
        }
        // If starttime exists, the button is used to stop the sction
        else {
            const stopTime = Date.now();
            clearInterval(timer);
            // SAVE THIS INFORMATION TO DATABASE FOR HISTORY (logged to the console for now)
            console.log({
                id: id,
                startedAt: new Date(startTime).toISOString(),
                stoppedAt: new Date(stopTime).toISOString(),
                durationSeconds: Math.round((stopTime - startTime) / 1000)
            });
            startTime = null;
            reset();
        }
    });
    // Use this reset to prefill activity info
    reset();
}