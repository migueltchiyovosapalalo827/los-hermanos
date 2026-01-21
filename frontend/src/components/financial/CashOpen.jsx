import { useState } from 'react'
import Input from '../common/Input'
import Button from '../common/Button'
import Alert from '../common/Alert'
import api from '../../services/api'
import { handleApiError } from '../../utils/errorHandler'
import { validateRequired, validatePositiveNumber } from '../../utils/validation'

function CashOpen({ onSuccess, onCancel }) {
  const [formData, setFormData] = useState({
    initial_amount: '',
    notes: ''
  })
  const [errors, setErrors] = useState({})
  const [loading, setLoading] = useState(false)

  const validate = () => {
    const newErrors = {}

    if (!validateRequired(formData.initial_amount)) {
      newErrors.initial_amount = 'Valor inicial é obrigatório'
    } else if (!validatePositiveNumber(formData.initial_amount)) {
      newErrors.initial_amount = 'Valor deve ser um número positivo'
    }

    setErrors(newErrors)
    return Object.keys(newErrors).length === 0
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    
    if (!validate()) return

    try {
      setLoading(true)
      await api.post('/cash-registers/open', {
        opening_amount: parseFloat(formData.initial_amount),
        notes: formData.notes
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

  return (
    <form onSubmit={handleSubmit}>
      <Input
        label="Valor Inicial (KZ)"
        name="initial_amount"
        type="number"
        step="0.01"
        value={formData.initial_amount}
        onChange={handleChange}
        error={errors.initial_amount}
        required
      />

      <Input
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
          {loading ? 'Abrindo...' : 'Abrir Caixa'}
        </Button>
      </div>
    </form>
  )
}

export default CashOpen

