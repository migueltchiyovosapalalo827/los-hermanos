import { useState } from 'react'
import Input from '../common/Input'
import Select from '../common/Select'
import Textarea from '../common/Textarea'
import Button from '../common/Button'
import Alert from '../common/Alert'
import api from '../../services/api'
import { handleApiError } from '../../utils/errorHandler'
import { validateRequired, validatePositiveNumber } from '../../utils/validation'

function MovementForm({ onSuccess, onCancel }) {
  const [formData, setFormData] = useState({
    type: 'income',
    amount: '',
    description: '',
    notes: ''
  })
  const [errors, setErrors] = useState({})
  const [loading, setLoading] = useState(false)

  const validate = () => {
    const newErrors = {}

    if (!validateRequired(formData.amount)) {
      newErrors.amount = 'Valor é obrigatório'
    } else if (!validatePositiveNumber(formData.amount)) {
      newErrors.amount = 'Valor deve ser um número positivo'
    }

    if (!validateRequired(formData.description)) {
      newErrors.description = 'Descrição é obrigatória'
    }

    setErrors(newErrors)
    return Object.keys(newErrors).length === 0
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    
    if (!validate()) return

    try {
      setLoading(true)
      await api.post('/financial-movements', {
        ...formData,
        amount: parseFloat(formData.amount)
      })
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

  const typeOptions = [
    { value: 'income', label: 'Entrada' },
    { value: 'expense', label: 'Saída' }
  ]

  return (
    <form onSubmit={handleSubmit}>
      <Select
        label="Tipo"
        name="type"
        value={formData.type}
        onChange={handleChange}
        options={typeOptions}
        error={errors.type}
      />

      <Input
        label="Valor (KZ)"
        name="amount"
        type="number"
        step="0.01"
        value={formData.amount}
        onChange={handleChange}
        error={errors.amount}
        required
      />

      <Input
        label="Descrição"
        name="description"
        value={formData.description}
        onChange={handleChange}
        error={errors.description}
        required
      />

      <Textarea
        label="Observações"
        name="notes"
        value={formData.notes}
        onChange={handleChange}
        error={errors.notes}
      />

      {errors.submit && (
        <Alert type="danger" message={errors.submit} />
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

export default MovementForm

