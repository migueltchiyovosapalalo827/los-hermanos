import { useState, useEffect } from 'react'
import { useSelector } from 'react-redux'
import Button from '../common/Button'
import api from '../../services/api'
import { formatDate, formatDateTime } from '../../utils/validation'
import './UserProfile.css'

function UserProfile({ user }) {
  const { user: currentUser } = useSelector((state) => state.auth)
  const [userData, setUserData] = useState(user)
  const [loading, setLoading] = useState(false)

  useEffect(() => {
    loadUserData()
  }, [user.id])

  const loadUserData = async () => {
    try {
      setLoading(true)
      const response = await api.get(`/users/${user.id}`)
      setUserData(response.data.data)
    } catch (error) {
      console.error('Erro ao carregar dados do usuário:', error)
    } finally {
      setLoading(false)
    }
  }

  const roles = {
    admin: 'Administrador',
    manager: 'Gerente',
    attendant: 'Atendente',
    cashier: 'Caixa'
  }

  if (loading) {
    return <div>Carregando...</div>
  }

  return (
    <div className="user-profile">
      <div className="profile-header">
        <div className="profile-avatar">
          {userData.name?.charAt(0).toUpperCase()}
        </div>
        <div className="profile-info">
          <h3>{userData.name}</h3>
          <p>{userData.email}</p>
        </div>
      </div>

      <div className="profile-details">
        <div className="detail-item">
          <label>Perfil:</label>
          <span>{roles[userData.role] || userData.role}</span>
        </div>
        <div className="detail-item">
          <label>Status:</label>
          <span className={`status-badge status-${userData.status}`}>
            {userData.status === 'active' ? 'Ativo' : 'Inativo'}
          </span>
        </div>
        {userData.created_at && (
          <div className="detail-item">
            <label>Cadastrado em:</label>
            <span>{formatDate(userData.created_at)}</span>
          </div>
        )}
        {userData.last_login && (
          <div className="detail-item">
            <label>Último acesso:</label>
            <span>{formatDateTime(userData.last_login)}</span>
          </div>
        )}
      </div>

      {(currentUser?.role === 'admin' || currentUser?.id === userData.id) && (
        <div className="profile-actions">
          <Button variant="primary" onClick={() => window.location.href = `/users?edit=${userData.id}`}>
            Editar Perfil
          </Button>
        </div>
      )}
    </div>
  )
}

export default UserProfile

