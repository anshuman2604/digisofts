module.exports = {
  content: [
    "./*.php",
    "./includes/**/*.php",
    "./products/**/*.php",
    "./services/**/*.php",
    "./admin/**/*.php",
    "./solutions/**/*.php",
    "./blog/**/*.php",
    "./forms/**/*.php",
    "./assets/js/**/*.js"
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          DEFAULT: '#004085',
          dark: '#002d5e',
          light: '#e6f0ff'
        },
        secondary: {
          DEFAULT: '#ff8c00',
          dark: '#cc7000',
          light: '#fff4e6'
        },
        success: {
          DEFAULT: '#28a745',
          dark: '#1e7e34',
          light: '#d4edda'
        },
        slate: {
          50: '#f8fafc',
          100: '#f1f5f9',
          200: '#e2e8f0',
          300: '#cbd5e1',
          400: '#94a3b8',
          500: '#64748b',
          600: '#475569',
          700: '#334155',
          800: '#1e293b',
          900: '#0f172a',
          950: '#020617',
        }
      },
      animation: {
        'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
        'fade-in': 'fadeIn 1s ease-out forwards',
        'marquee': 'marquee 40s linear infinite',
        'float': 'float 5s ease-in-out infinite',
        'spin-slow': 'spin 12s linear infinite',
        'gradient-x': 'gradientX 6s ease infinite',
        'clock-tick': 'clockTick 8s linear infinite',
        'clock-tick-slow': 'clockTick 60s linear infinite',
        'bar-rise-1': 'barRise1 3s ease-in-out infinite',
        'bar-rise-2': 'barRise2 3s ease-in-out infinite 0.4s',
        'bar-rise-3': 'barRise3 3s ease-in-out infinite 0.8s',
        'heartbeat-line': 'heartbeatLine 2s ease-in-out infinite',
        'badge-spin': 'badgeSpin 20s linear infinite',
      },
      keyframes: {
        lightSweep: {
          '0%': { transform: 'translateX(-100%) skewX(-12deg)' },
          '100%': { transform: 'translateX(200%) skewX(-12deg)' }
        },
        logoBreathe: {
          '0%, 100%': { transform: 'scale(1)', filter: 'drop-shadow(0 0 10px rgba(0,64,133,0))' },
          '50%': { transform: 'scale(1.05)', filter: 'drop-shadow(0 0 25px rgba(0,64,133,0.3))' }
        },
        fadeInUp: {
          '0%': { opacity: '0', transform: 'translateY(20px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' }
        },
        fadeIn: {
          '0%': { opacity: '0' },
          '100%': { opacity: '1' }
        },
        marquee: {
          '0%': { transform: 'translateX(0%)' },
          '100%': { transform: 'translateX(-50%)' }
        },
        float: {
          '0%, 100%': { transform: 'translateY(0)' },
          '50%': { transform: 'translateY(-15px)' }
        },
        gradientX: {
          '0%, 100%': { 'background-size': '200% 200%', 'background-position': 'left center' },
          '50%': { 'background-size': '200% 200%', 'background-position': 'right center' }
        },
        clockTick: {
          '0%': { transform: 'rotate(0deg)' },
          '100%': { transform: 'rotate(360deg)' }
        },
        barRise1: {
          '0%, 100%': { height: '30%' },
          '50%': { height: '70%' }
        },
        barRise2: {
          '0%, 100%': { height: '50%' },
          '50%': { height: '90%' }
        },
        barRise3: {
          '0%, 100%': { height: '40%' },
          '50%': { height: '80%' }
        },
        heartbeatLine: {
          '0%': { 'stroke-dashoffset': '200' },
          '100%': { 'stroke-dashoffset': '0' }
        },
        badgeSpin: {
          '0%': { transform: 'rotate(0deg)' },
          '100%': { transform: 'rotate(360deg)' }
        }
      }
    },
  },
  plugins: [],
}