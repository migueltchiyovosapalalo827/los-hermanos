import './Button.css'

function Button({ children, variant = 'primary', onClick, disabled, type = 'button', ...props }) {
  return (
    <button
      type={type}
      className={`btn btn-${variant}`}
      onClick={onClick}
      disabled={disabled}
      {...props}
    >
      {children}
    </button>
  )
}

export default Button

