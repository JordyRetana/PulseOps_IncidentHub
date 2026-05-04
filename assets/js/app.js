document.querySelectorAll('.panel, .metrics article, .incident').forEach((element, index) => {
  element.style.animationDelay = `${index * 45}ms`;
});

