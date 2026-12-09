
import { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { loginUser } from '../../api.js'
import PasswordInput from '../components/PasswordInput'

function Login({ setUser, setCsrfToken }) {

  const navigate = useNavigate()

  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')

  async function handleLogin(e) {

    e.preventDefault()

    try {

      const data = await loginUser({ email, password })

      if (data.success) {

        setUser(data.data.user)
        setCsrfToken(data.data.csrf_token)

        navigate('/')

      } else {

        alert(data.message)

      }

    } catch (error) {
      alert(error.message || 'Unable to connect to the server.')
    }
  }

  return (
    <div className="auth-container">

      <form className="auth-card" onSubmit={handleLogin}>

        <div className="auth-logo">
          Pangutana<span>Bai</span>
        </div>

        <h2>Welcome Back!</h2>

        <p>Log in to continue the conversation.</p>

        <label>Email Address</label>

        <input
          type="email"
          placeholder="Enter your email"
          value={email}
          onChange={e => setEmail(e.target.value)}
          required
        />

        <label htmlFor="login-password">Password</label>

        <PasswordInput
          id="login-password"
          placeholder="Enter your password"
          autoComplete="current-password"
          value={password}
          onChange={e => setPassword(e.target.value)}
          required
        />

        <button type="submit" className="primary-btn full-btn">
          Login
        </button>

        <div className="auth-footer">
          Don't have an account? <Link to="/register">Register</Link>
        </div>

      </form>

    </div>
  )
}

export default Login
