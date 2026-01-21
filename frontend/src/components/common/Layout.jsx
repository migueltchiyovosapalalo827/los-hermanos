import { Link, useLocation, useNavigate } from 'react-router-dom'
import { useDispatch, useSelector } from 'react-redux'
import { logout } from '../../store/slices/authSlice'
import './Layout.css'

function Layout({ children }) {
  const location = useLocation()
  const navigate = useNavigate()
  const dispatch = useDispatch()
  const { user } = useSelector((state) => state.auth)

  const handleLogout = () => {
    dispatch(logout())
    navigate('/login')
  }

  const isActive = (path) => location.pathname === path

  return (
    <div className="layout">
      <aside className="sidebar">
        <div className="sidebar-header">
          <h2>Los Hermanos</h2>
        </div>
        <nav className="sidebar-nav">
          <Link to="/dashboard" className={isActive('/dashboard') ? 'active' : ''}>
            Dashboard
          </Link>
          <Link to="/users" className={isActive('/users') ? 'active' : ''}>
            Usuários
          </Link>
          <Link to="/fuels" className={isActive('/fuels') ? 'active' : ''}>
            Combustíveis
          </Link>
          <Link to="/pumps" className={isActive('/pumps') ? 'active' : ''}>
            Bombas
          </Link>
          <Link to="/sales" className={isActive('/sales') ? 'active' : ''}>
            Vendas
          </Link>
          <Link to="/financial" className={isActive('/financial') ? 'active' : ''}>
            Financeiro
          </Link>
          <Link to="/clients" className={isActive('/clients') ? 'active' : ''}>
            Clientes
          </Link>
          <Link to="/suppliers" className={isActive('/suppliers') ? 'active' : ''}>
            Fornecedores
          </Link>
          <Link to="/reports" className={isActive('/reports') ? 'active' : ''}>
            Relatórios
          </Link>
          {user?.role === 'admin' && (
            <Link to="/audit-logs" className={isActive('/audit-logs') ? 'active' : ''}>
              Logs de Auditoria
            </Link>
          )}
        </nav>
        <div className="sidebar-footer">
          <div className="user-info">
            <span>{user?.name || 'Usuário'}</span>
            <small>{user?.role || ''}</small>
          </div>
          <button onClick={handleLogout} className="logout-btn">
            Sair
          </button>
        </div>
      </aside>
      <main className="main-content">
        {children}
      </main>
    </div>
  )
}

export default Layout

