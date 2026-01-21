import { useEffect, useState } from 'react'
import { useSelector } from 'react-redux'
import Layout from '../common/Layout'
import Button from '../common/Button'
import Modal from '../common/Modal'
import Table from '../common/Table'
import Alert from '../common/Alert'
import UserForm from './UserForm'
import UserProfile from './UserProfile'
import api from '../../services/api'
import { handleApiError } from '../../utils/errorHandler'
import './Users.css'

function Users() {
  const { user: currentUser } = useSelector((state) => state.auth)
  const [users, setUsers] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(null)
  const [success, setSuccess] = useState(null)
  const [showForm, setShowForm] = useState(false)
  const [showProfile, setShowProfile] = useState(false)
  const [selectedUser, setSelectedUser] = useState(null)
  const [editingUser, setEditingUser] = useState(null)

  useEffect(() => {
    loadUsers()
  }, [])

  const loadUsers = async () => {
    try {
      setLoading(true)
      const response = await api.get('/users')
      setUsers(response.data.data || [])
      setError(null)
    } catch (err) {
      setError(handleApiError(err))
    } finally {
      setLoading(false)
    }
  }

  const handleCreate = () => {
    setEditingUser(null)
    setShowForm(true)
  }

  const handleEdit = (user) => {
    setEditingUser(user)
    setShowForm(true)
  }

  const handleViewProfile = (user) => {
    setSelectedUser(user)
    setShowProfile(true)
  }

  const handleDelete = async (userId) => {
    if (!window.confirm('Tem certeza que deseja excluir este usuário?')) {
      return
    }

    try {
      await api.delete(`/users/${userId}`)
      setSuccess('Usuário excluído com sucesso!')
      loadUsers()
      setTimeout(() => setSuccess(null), 3000)
    } catch (err) {
      setError(handleApiError(err))
    }
  }

  const handleFormClose = () => {
    setShowForm(false)
    setEditingUser(null)
  }

  const handleFormSuccess = () => {
    setShowForm(false)
    setEditingUser(null)
    setSuccess('Usuário salvo com sucesso!')
    loadUsers()
    setTimeout(() => setSuccess(null), 3000)
  }

  const canEdit = (user) => {
    return currentUser?.role === 'admin' || currentUser?.id === user.id
  }

  const canDelete = (user) => {
    return currentUser?.role === 'admin' && currentUser?.id !== user.id
  }

  const columns = [
    { key: 'id', label: 'ID' },
    { key: 'name', label: 'Nome' },
    { key: 'email', label: 'Email' },
    {
      key: 'role',
      label: 'Perfil',
      render: (value) => {
        const roles = {
          admin: 'Administrador',
          manager: 'Gerente',
          operator: 'Operador',
          cashier: 'Caixa'
        }
        return roles[value] || value
      }
    },
    {
      key: 'status',
      label: 'Status',
      render: (value) => (
        <span className={`status-badge status-${value}`}>
          {value === 'active' ? 'Ativo' : 'Inativo'}
        </span>
      )
    }
  ]

  const actions = (user) => (
    <>
      <Button variant="outline" onClick={() => handleViewProfile(user)}>
        Ver Perfil
      </Button>
      {canEdit(user) && (
        <Button variant="primary" onClick={() => handleEdit(user)}>
          Editar
        </Button>
      )}
      {canDelete(user) && (
        <Button variant="danger" onClick={() => handleDelete(user.id)}>
          Excluir
        </Button>
      )}
    </>
  )

  return (
    <Layout>
      <div className="users-page">
        <div className="page-header">
          <h1>Usuários</h1>
          {currentUser?.role === 'admin' && (
            <Button onClick={handleCreate}>Novo Usuário</Button>
          )}
        </div>

        {error && <Alert type="danger" message={error} onClose={() => setError(null)} />}
        {success && <Alert type="success" message={success} onClose={() => setSuccess(null)} />}

        {loading ? (
          <div className="loading">Carregando...</div>
        ) : (
          <Table
            columns={columns}
            data={users}
            actions={actions}
            emptyMessage="Nenhum usuário encontrado"
          />
        )}

        <Modal
          isOpen={showForm}
          onClose={handleFormClose}
          title={editingUser ? 'Editar Usuário' : 'Novo Usuário'}
          size="medium"
        >
          <UserForm
            user={editingUser}
            onSuccess={handleFormSuccess}
            onCancel={handleFormClose}
          />
        </Modal>

        <Modal
          isOpen={showProfile}
          onClose={() => setShowProfile(false)}
          title="Perfil do Usuário"
          size="medium"
        >
          {selectedUser && <UserProfile user={selectedUser} />}
        </Modal>
      </div>
    </Layout>
  )
}

export default Users
