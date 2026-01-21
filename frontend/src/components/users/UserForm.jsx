import { useState, useEffect } from 'react'
import Input from '../common/Input'
import Select from '../common/Select'
import Button from '../common/Button'
import api from '../../services/api'
import { handleApiError } from '../../utils/errorHandler'
import { validateEmail, validateRequired, validateMinLength } from '../../utils/validation'

function UserForm({ user, onSuccess, onCancel }) {
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    password: '',
    role: 'operator',
    status: 'active'
  })
  const [errors, setErrors] = useState({})
  const [loading, setLoading] = useState(false)

  useEffect(() => {
    if (user) {
      setFormData({
        name: user.name || '',
        email: user.email || '',
        password: '',
        role: user.role || 'attendant',
        status: user.status || 'active'
      })
    }
  }, [user])

  const validate = () => {
    const newErrors = {}

    if (!validateRequired(formData.name)) {
      newErrors.name = 'Nome é obrigatório'
    }

    if (!validateRequired(formData.email)) {
      newErrors.email = 'Email é obrigatório'
    } else if (!validateEmail(formData.email)) {
      newErrors.email = 'Email inválido'
    }

    if (!user && !validateRequired(formData.password)) {
      newErrors.password = 'Senha é obrigatória'
    } else if (formData.password && !validateMinLength(formData.password, 6)) {
      newErrors.password = 'Senha deve ter no mínimo 6 caracteres'
    }

    setErrors(newErrors)
    return Object.keys(newErrors).length === 0
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    
    if (!validate()) return

    try {
      setLoading(true)
      const data = { ...formData }
      if (user && !data.password) {
        delete data.password
      }

      if (user) {
        await api.put(`/users/${user.id}`, data)
      } else {
        await api.post('/users', data)
      }

      onSuccess()
    } catch (error) {
      const errorMessage = handleApiError(error)
      setErrors({ submit: errorMessage })
    } finally {
      setLoading(false)
    }
  }

  const handleChange = (e) => {
    const { name, value } = e.target
    setFormData(prev => ({ ...prev, [name]: value }))
    if (errors[name]) {
      setErrors(prev => ({ ...prev, [name]: null }))
    }
  }
  const roleOptions = [
    { value: 'admin', label: 'Administrador' },
    { value: 'manager', label: 'Gerente' },
    { value: 'operator', label: 'Operador' },
    { value: 'cashier', label: 'Caixa' }
  ]

  const statusOptions = [
    { value: 'active', label: 'Ativo' },
    { value: 'inactive', label: 'Inativo' }
  ]

  return (
    <form onSubmit={handleSubmit}>
      <Input
        label="Nome"
        name="name"
        value={formData.name}
        onChange={handleChange}
        error={errors.name}
        required
      />

      <Input
        label="Email"
        name="email"
        type="email"
        value={formData.email}
        onChange={handleChange}
        error={errors.email}
        required
      />

      <Input
        label={user ? 'Nova Senha (deixe em branco para manter)' : 'Senha'}
        name="password"
        type="password"
        value={formData.password}
        onChange={handleChange}
        error={errors.password}
        required={!user}
      />

      <Select
        label="Perfil"
        name="role"
        value={formData.role}
        onChange={handleChange}
        options={roleOptions}
        error={errors.role}
      />

      <Select
        label="Status"
        name="status"
        value={formData.status}
        onChange={handleChange}
        options={statusOptions}
        error={errors.status}
      />

      {errors.submit && (
        <div style={{ color: '#e74c3c', marginBottom: '1rem' }}>
          {errors.submit}
        </div>
      )}

      <div style={{ display: 'flex', gap: '1rem', justifyContent: 'flex-end', marginTop: '1.5rem' }}>
        <Button type="button" variant="secondary" onClick={onCancel}>
          Cancelar
        </Button>
        <Button type="submit" variant="primary" disabled={loading}>
          {loading ? 'Salvando...' : 'Salvar'}
        </Button>
      </div>
    </form>
  )
}

export default UserForm

