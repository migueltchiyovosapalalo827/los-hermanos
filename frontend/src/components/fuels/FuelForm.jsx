import { useState, useEffect } from 'react'
import Input from '../common/Input'
import Select from '../common/Select'
import Button from '../common/Button'
import api from '../../services/api'
import { handleApiError } from '../../utils/errorHandler'
import { validateRequired, validatePositiveNumber } from '../../utils/validation'

function FuelForm({ fuel, onSuccess, onCancel }) {
  const [formData, setFormData] = useState({
    name: '',
    code: '',
    unit: 'liters',
    status: 'active',
    min_stock_level: 0
  })
  const [errors, setErrors] = useState({})
  const [loading, setLoading] = useState(false)

  useEffect(() => {
    if (fuel) {
      setFormData({
        name: fuel.name || '',
        code: fuel.code || '',
        unit: fuel.unit || 'liters',
        status: fuel.status || 'active',
        min_stock_level: fuel.min_stock_level || 0
      })
    }
  }, [fuel])

  const validate = () => {
    const newErrors = {}

    if (!validateRequired(formData.name)) {
      newErrors.name = 'Nome é obrigatório'
    }

    if (!validateRequired(formData.code)) {
      newErrors.code = 'Código é obrigatório'
    }

    if (!validateRequired(formData.unit)) {
      newErrors.unit = 'Unidade é obrigatória'
    }

    if (!validateRequired(formData.status)) {
      newErrors.status = 'Status é obrigatório'
    } 

    if (!validateRequired(formData.min_stock_level)) {
      newErrors.min_stock_level = 'Nível mínimo é obrigatório'
    } else if (!validatePositiveNumber(formData.min_stock_level)) {
      newErrors.min_stock_level = 'Nível mínimo deve ser um número positivo'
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
        min_stock_level: parseFloat(formData.min_stock_level)
      }

      if (fuel) {
        await api.put(`/fuels/${fuel.id}`, data)
      } else {
        await api.post('/fuels', data)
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

  const unitOptions = [
    { value: 'liters', label: 'Litros' },
    { value: 'gallons', label: 'Galões' },
    { value: 'kilograms', label: 'Kilogramas' },
    { value: 'meters', label: 'Metros cúbicos' }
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
        label="Código"
        name="code"
        value={formData.code}
        onChange={handleChange}
        error={errors.code}
        required
      />

    {/* unit */}
    <Select
      label="Unidade"
      name="unit"
      value={formData.unit}
      onChange={handleChange}
      options={unitOptions}
      error={errors.unit}
      required
    />

      <Select
        label="Status"
        name="status"
        value={formData.status}
        onChange={handleChange}
        options={statusOptions}
        error={errors.status}
      />
      <Input
        label="Nível Mínimo"
        name="min_stock_level"
        type="number"
        step="0.01"
        min="0.01"
        value={formData.min_stock_level}
        onChange={handleChange}
        error={errors.min_stock_level}
        required
        placeholder="Ex: 1000.00"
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

export default FuelForm

