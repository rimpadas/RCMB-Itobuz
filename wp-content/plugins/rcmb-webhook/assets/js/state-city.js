document.addEventListener('DOMContentLoaded', function () {
  const stateField = document.querySelector('#wpforms-401-field_22');
  const cityField = document.querySelector('#wpforms-401-field_23');

  if (!stateField || !cityField || !window.RCMB_STATE_CITY) return;

  cityField.disabled = true;

  const cityCache = {};
  let activeRequestId = 0;

  function renderCities(cities) {
    cityField.innerHTML = '<option value="">Select City</option>';

    cities.forEach(function (city) {
      const option = document.createElement('option');
      option.value = city;
      option.textContent = city;
      cityField.appendChild(option);
    });

    cityField.disabled = false;
  }

  stateField.addEventListener('change', async function () {
    const state = this.value;
    const requestId = ++activeRequestId;

    cityField.innerHTML = '<option value="">Loading...</option>';
    cityField.disabled = true;

    if (!state) {
      cityField.innerHTML = '<option value="">Select City</option>';
      cityField.disabled = false;
      return;
    }

    if (cityCache[state]) {
      renderCities(cityCache[state]);
      return;
    }

    try {
      const body = new URLSearchParams({
        action: 'rcmb_get_cities_by_state',
        nonce: RCMB_STATE_CITY.nonce,
        state: state
      });

      const response = await fetch(RCMB_STATE_CITY.ajaxUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body
      });

      const result = await response.json();

      if (requestId !== activeRequestId) return;

      if (!result.success || !Array.isArray(result.data)) {
        cityField.innerHTML = '<option value="">Select City</option>';
        cityField.disabled = false;
        return;
      }

      cityCache[state] = result.data;
      renderCities(result.data);
    } catch (error) {
      if (requestId !== activeRequestId) return;

      cityField.innerHTML = '<option value="">Select City</option>';
      cityField.disabled = false;
      console.error('City loading failed:', error);
    }
  });
});

document.addEventListener('DOMContentLoaded', function () {
  jQuery(function ($) {
    const element = document.querySelector('#wpforms-form-401');

    if (element) {
      $.validator.addMethod(
        'rcmbNameOnly',
        function (value, element) {
          const trimmed = $.trim(value);
          return this.optional(element) || (trimmed.length > 0 && /^[A-Za-z\s]+$/.test(trimmed));
        },
        'Name should contain only alphabets.'
      );
  
      $('#wpforms-401-field_1').rules('add', {
        rcmbNameOnly: true
      });
    }
  });
});
