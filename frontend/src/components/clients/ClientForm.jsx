import { useState, useEffect } from 'react'
import Input from '../common/Input'
import Select from '../common/Select'
import Button from '../common/Button'
import api from '../../services/api'
import { handleApiError } from '../../utils/errorHandler'
import { validateRequired, validateEmail, validateCPF, validateCNPJ } from '../../utils/validation'

function ClientForm({ client, onSuccess, onCancel }) {
  const [formData, setFormData] = useState({
    name: '',
    type: 'individual',
    document: '',
    email: '',
    phone: '',
    address: '',
    credit_limit: ''
  })
  const [errors, setErrors] = useState({})
  const [loading, setLoading] = useState(false)

  useEffect(() => {
    if (client) {
      setFormData({
        name: client.name || '',
        type: client.type || 'individual',
        document: client.document || '',
        email: client.email || '',
        phone: client.phone || '',
        address: client.address || '',
        credit_limit: client.credit_limit || ''
      })
    }
  }, [client])

  const validate = () => {
    const newErrors = {}

    if (!validateRequired(formData.name)) {
      newErrors.name = 'Nome é obrigatório'
    }

    if (!validateRequired(formData.document)) {
      newErrors.document = 'o numero de identificação fiscal é obrigatório'
    } 

    if (formData.email && !validateEmail(formData.email)) {
      newErrors.email = 'Email inválido'
    }

    setErrors(newErrors)
    return Object.keys(newErrors).length === 0
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    
    if (!validate()) return

    try {
      setLoading(true)
      const data = {
        ...formData,
        credit_limit: formData.credit_limit ? parseFloat(formData.credit_limit) : 0
      }

      if (client) {
        await api.put(`/customers/${client.id}`, data)
      } else {
        await api.post('/customers', data)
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

  const documentTypeOptions = [
    { value: 'individual', label: 'Pessoa Física' },
    { value: 'company', label: 'Pessoa Jurídica' }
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

      <Select
        label="Tipo de Cliente"
        name="type"
        value={formData.document_type}
        onChange={handleChange}
        options={documentTypeOptions}
        error={errors.document_type}
      />

      <Input
        label="Numero de Identificação Fiscal"
        name="document"
        value={formData.document}
        onChange={handleChange}
        error={errors.document}
        required
      />

      <Input
        label="Email"
        name="email"
        type="email"
        value={formData.email}
        onChange={handleChange}
        error={errors.email}
      />

      <Input
        label="Telefone"
        name="phone"
        value={formData.phone}
        onChange={handleChange}
        error={errors.phone}
      />

      <Input
        label="Endereço"
        name="address"
        value={formData.address}
        onChange={handleChange}
        error={errors.address}
      />

      <Input
        label="Limite de Crédito (KZ)"
        name="credit_limit"
        type="number"
        step="0.01"
        value={formData.credit_limit}
        onChange={handleChange}
        error={errors.credit_limit}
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

export default ClientForm

