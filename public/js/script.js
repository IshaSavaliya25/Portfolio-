// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
  anchor.addEventListener("click", function (e) {
    e.preventDefault()
    const target = document.querySelector(this.getAttribute("href"))
    if (target) {
      target.scrollIntoView({
        behavior: "smooth",
        block: "start",
      })
    }
  })
})

// Terminal typing animation
const terminalText = document.getElementById("terminal-text")
const text = "=(CreativeDeveloper)=>"
let index = 0

function typeText() {
  if (index < text.length) {
    terminalText.textContent += text.charAt(index)
    index++
    setTimeout(typeText, 100)
  }
}

// Start typing animation when page loads
window.addEventListener("load", () => {
  setTimeout(typeText, 1000)
})

// Create animated stars
function createStars() {
  const starsContainer = document.querySelector(".stars")
  const numberOfStars = 50

  for (let i = 0; i < numberOfStars; i++) {
    const star = document.createElement("div")
    star.className = "star"
    star.style.left = Math.random() * 100 + "%"
    star.style.top = Math.random() * 100 + "%"
    star.style.animationDelay = Math.random() * 3 + "s"
    starsContainer.appendChild(star)
  }
}

// Initialize stars
createStars()

// Intersection Observer for animations
const observerOptions = {
  threshold: 0.1,
  rootMargin: "0px 0px -50px 0px",
}

const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = "1"
      entry.target.style.transform = "translateY(0)"

      // Animate skill bars
      if (entry.target.classList.contains("skill-card")) {
        const progressBar = entry.target.querySelector(".skill-progress")
        const width = progressBar.getAttribute("data-width")
        setTimeout(() => {
          progressBar.style.width = width + "%"
        }, 200)
      }
    }
  })
}, observerOptions)

// Observe elements for animation
document.addEventListener("DOMContentLoaded", () => {
  // Add initial styles for animation
  const animatedElements = document.querySelectorAll(".about-card, .skill-card, .project-card")
  animatedElements.forEach((el, index) => {
    el.style.opacity = "0"
    el.style.transform = "translateY(50px)"
    el.style.transition = `all 0.6s ease ${index * 0.1}s`
    observer.observe(el)
  })
})

// Navbar background on scroll
window.addEventListener("scroll", () => {
  const navbar = document.querySelector(".navbar")
  if (window.scrollY > 100) {
    navbar.style.background = "rgba(0, 0, 0, 0.95)"
  } else {
    navbar.style.background = "rgba(0, 0, 0, 0.9)"
  }
})

// Terminal button hover effects
document.querySelectorAll(".terminal-button").forEach((button) => {
  button.addEventListener("mouseenter", () => {
    const cursor = button.querySelector(".terminal-cursor")
    if (cursor) {
      cursor.style.animationDuration = "0.5s"
    }
  })

  button.addEventListener("mouseleave", () => {
    const cursor = button.querySelector(".terminal-cursor")
    if (cursor) {
      cursor.style.animationDuration = "1s"
    }
  })
})

// Add parallax effect to hero section
window.addEventListener("scroll", () => {
  const scrolled = window.pageYOffset
  const heroBackground = document.querySelector(".hero-background")
  if (heroBackground) {
    heroBackground.style.transform = `translateY(${scrolled * 0.5}px)`
    heroBackground.style.opacity = 1 - scrolled / window.innerHeight
  }
})

// Add click effects to buttons
document.querySelectorAll(".btn, .project-link, .terminal-button").forEach((button) => {
  button.addEventListener("click", function (e) {
    // Create ripple effect
    const ripple = document.createElement("span")
    const rect = this.getBoundingClientRect()
    const size = Math.max(rect.width, rect.height)
    const x = e.clientX - rect.left - size / 2
    const y = e.clientY - rect.top - size / 2

    ripple.style.width = ripple.style.height = size + "px"
    ripple.style.left = x + "px"
    ripple.style.top = y + "px"
    ripple.classList.add("ripple")

    this.appendChild(ripple)

    setTimeout(() => {
      ripple.remove()
    }, 600)
  })
})

// Add ripple effect styles
const style = document.createElement("style")
style.textContent = `
    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: scale(0);
        animation: ripple 0.6s linear;
        pointer-events: none;
    }

    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
`
document.head.appendChild(style)

// Add loading animation
window.addEventListener("load", () => {
  document.body.style.opacity = "0"
  document.body.style.transition = "opacity 0.5s ease"

  setTimeout(() => {
    document.body.style.opacity = "1"
  }, 100)
})

// Add loading animation
window.addEventListener("load", () => {
  document.body.style.opacity = "0"
  document.body.style.transition = "opacity 0.5s ease"

  setTimeout(() => {
    document.body.style.opacity = "1"
  }, 100)
})

// 👉 ADD IMAGE COLOR HOVER HERE
document.querySelectorAll('.bw-img').forEach(img => {
  const originalSrc = img.src
  const colorSrc = img.dataset.color

  img.addEventListener('mouseenter', () => {
    img.src = colorSrc
  })

  img.addEventListener('mouseleave', () => {
    img.src = originalSrc
  })
})

// Mobile menu toggle (if needed)
const createMobileMenu = () => {
  const navbar = document.querySelector(".navbar")
  const navMenu = document.querySelector(".nav-menu")

  if (window.innerWidth <= 768) {
    const menuToggle = document.createElement("button")
    menuToggle.innerHTML = "☰"
    menuToggle.className = "mobile-menu-toggle"
    menuToggle.style.cssText = `
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            display: block;
        `

    const navContainer = document.querySelector(".nav-container")
    navContainer.appendChild(menuToggle)

    menuToggle.addEventListener("click", () => {
      navMenu.style.display = navMenu.style.display === "flex" ? "none" : "flex"
      navMenu.style.flexDirection = "column"
      navMenu.style.position = "absolute"
      navMenu.style.top = "100%"
      navMenu.style.left = "0"
      navMenu.style.right = "0"
      navMenu.style.background = "rgba(0, 0, 0, 0.95)"
      navMenu.style.padding = "1rem"
    })
  }
}

// Initialize mobile menu on resize
window.addEventListener("resize", createMobileMenu)
createMobileMenu()

