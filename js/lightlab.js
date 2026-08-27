const lab = document.querySelector("[data-light-lab]");

if (lab) {
  const slider = lab.querySelector("[data-light-slider]");
  const triggerSlider = lab.querySelector("[data-trigger-slider]");
  const sky = lab.querySelector("[data-sky]");
  const lamp = lab.querySelector("[data-lamp]");

  function updateExperiment() {
    const light = Number(slider.value);
    const trigger = Number(triggerSlider.value);
    const darkResistance = 200;
    const brightResistance = 1;
    const resistance =
      darkResistance * (brightResistance / darkResistance) ** (light / 100);
    const voltage = 5 * (10 / (resistance + 10));
    const lampOn = light < trigger;

    lab.querySelector("[data-slider-output]").textContent = `${light}%`;
    lab.querySelector("[data-trigger-output]").textContent = `${trigger}%`;
    lab.querySelector("[data-light-reading]").textContent = `${light}%`;
    lab.querySelector("[data-resistance]").textContent =
      resistance.toFixed(2);
    lab.querySelector("[data-voltage]").textContent = voltage.toFixed(2);
    lab.querySelector("[data-status]").textContent =
      `Lamp is ${lampOn ? "ON" : "OFF"}: ${light}% light is ` +
      `${lampOn ? "below" : "at or above"} the ${trigger}% trigger.`;

    sky.style.setProperty("--light-level", `${light}%`);
    lab.querySelector("[data-sun]").style.opacity = String(light / 100);
    lab.querySelector("[data-moon]").style.opacity = String(1 - light / 100);
    lamp.classList.toggle("is-on", lampOn);
  }

  slider.addEventListener("input", updateExperiment);
  triggerSlider.addEventListener("input", updateExperiment);
  updateExperiment();
}
