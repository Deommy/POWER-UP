setInterval(() => {
  textElement.style.opacity = 0;
  setTimeout(() => {
    index = (index + 1) % quotes.length;
    textElement.textContent = quotes[index];
    textElement.style.opacity = 1;
  }, 500);
}, 5000);
