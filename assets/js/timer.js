document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".wpt-timer").forEach((timer) => {
    let style = timer.dataset.style || "default";

    let originalTarget = new Date(timer.dataset.datetime);
    let target = originalTarget.getTime();
    let message = timer.dataset.message || "Expired";
    let expiryAction = timer.dataset.expiryAction || "message";
    let recurringInterval = parseInt(timer.dataset.recurringInterval) || 0;
    let recurringType = timer.dataset.recurringType || "none";

    function createFlipBox(value, label, changed) {
    return `
        <div class="flip-box">
            <div class="flip-inner ${changed ? 'animate' : ''}">
                <span class="flip-number">${value}</span>
            </div>
            <small>${label}</small>
        </div>
    `;
}

function circleSVG(percent, label, value) {
  const r = 36;                         // radius
  const c = 2 * Math.PI * r;            // circumference
  const offset = c - (percent / 100) * c;

  return `
    <div class="wpt-circle">
      <svg width="90" height="90" viewBox="0 0 90 90">
        <circle cx="45" cy="45" r="${r}" class="bg"></circle>
        <circle cx="45" cy="45" r="${r}" class="progress"
          style="stroke-dasharray:${c}; stroke-dashoffset:${offset};"></circle>
      </svg>
      <div class="wpt-circle-text">
        <span>${value}</span>
        <small>${label}</small>
      </div>
    </div>
  `;
}

    function renderTimer(days, hours, minutes, seconds) {
      if (style === "boxed") {
        timer.innerHTML = `
          <div class="wpt-box">
            <div><span>${days}</span><small>D</small></div>
            <div><span>${hours}</span><small>H</small></div>
            <div><span>${minutes}</span><small>M</small></div>
            <div><span>${seconds}</span><small>S</small></div>
          </div>
        `;
      } else if (style === "minimal") {
        timer.innerHTML = `
          <div class="wpt-minimal">
            ${hours}:${minutes}:${seconds}
          </div>
        `;
      } else if (style === "flip") {
         timer.innerHTML = `
        <div class="wpt-flip">
            ${createFlipBox(days, "D", prev.d !== days)}
            ${createFlipBox(hours, "H", prev.h !== hours)}
            ${createFlipBox(minutes, "M", prev.m !== minutes)}
            ${createFlipBox(seconds, "S", prev.s !== seconds)}
        </div>
    `;

    prev = { d: days, h: hours, m: minutes, s: seconds };
      } 
      else if (style === "circular") {

  // normalize percentages
  const pD = days > 0 ? 100 : 0;            // simple (days not cyclic)
  const pH = (hours / 24) * 100;
  const pM = (minutes / 60) * 100;
  const pS = (seconds / 60) * 100;

  timer.innerHTML = `
    <div class="wpt-circular-wrap">
      ${circleSVG(pD, "D", days)}
      ${circleSVG(pH, "H", hours)}
      ${circleSVG(pM, "M", minutes)}
      ${circleSVG(pS, "S", seconds)}
    </div>
  `;
}
      else {
        timer.innerHTML = `${days}d ${hours}h ${minutes}m ${seconds}s`;
        setTimeout(() => {
          document.querySelectorAll(".flip-inner").forEach((el) => {
            el.classList.add("animate");
            setTimeout(() => el.classList.remove("animate"), 300);
          });
        }, 50);
      }
    }

    let prev = { d: null, h: null, m: null, s: null };

    function updateTimer() {
      let now = new Date().getTime();
      let diff = target - now;

      if (diff <= 0) {
        if (recurringType !== "none") {
          let nextTarget = new Date(originalTarget);

          if (recurringType === "minutes" && recurringInterval > 0) {
            while (nextTarget.getTime() <= now) {
              nextTarget = new Date(
                nextTarget.getTime() + recurringInterval * 60000,
              );
            }
          } else if (recurringType === "daily") {
            while (nextTarget.getTime() <= now) {
              nextTarget.setDate(nextTarget.getDate() + 1);
            }
          } else if (recurringType === "weekly") {
            while (nextTarget.getTime() <= now) {
              nextTarget.setDate(nextTarget.getDate() + 7);
            }
          } else if (recurringType === "monthly") {
            while (nextTarget.getTime() <= now) {
              nextTarget.setMonth(nextTarget.getMonth() + 1);
            }
          }

          target = nextTarget.getTime();
          diff = target - now;
        } else {
          if (expiryAction === "hide") {
            timer.style.display = "none";
            return;
          } else {
            timer.innerHTML = message;
            return;
          }
        }
      }

      let days = Math.floor(diff / (1000 * 60 * 60 * 24));
      let hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
      let minutes = Math.floor((diff / (1000 * 60)) % 60);
      let seconds = Math.floor((diff / 1000) % 60);
      console.log("STYLE VALUE:", style);

      // ✅ CALL FUNCTION HERE
      renderTimer(days, hours, minutes, seconds);
    }

    updateTimer();
    setInterval(updateTimer, 1000);
  });
});
