import { useState, useEffect } from 'react'
import Input from '../common/Input'
import Select from '../common/Select'
import Button from '../common/Button'
import api from '../../services/api'
import { handleApiError } from '../../utils/errorHandler'
import { validateRequired, validatePositiveNumber } from '../../utils/validation'

function PumpForm({ pump, onSuccess, onCancel }) {
  const [formData, setFormData] = useState({
    number: 0,
    fuel_id: 0,
    status: 'active',
    code: ''
  })
  const [fuels, setFuels] = useState([])
  const [errors, setErrors] = useState({})
  const [loading, setLoading] = useState(false)

  useEffect(() => {
    loadFuels()
    if (pump) {
      setFormData({
        number: pump.number || 0,
        fuel_id: pump.fuel_id || '',
        status: pump.status || 'active',
        code: pump.code || ''
      })
    }
  }, [pump])

  const loadFuels = async () => {
    try {
      const response = await api.get('/fuels')
      if (response.data.data) {
        setFormData(prev => ({ ...prev, fuel_id: response.data.data[0].id }))
      }
      setFuels(response.data.data || [])
    } catch (error) {
      console.error('Erro ao carregar combustíveis:', error)
    }
  }

  const validate = () => {
    const newErrors = {}

    if (!validateRequired(formData.number)) {
      newErrors.number = 'Número da bomba é obrigatório'
    } else if (!validatePositiveNumber(formData.number)) {
      newErrors.number = 'Número deve ser um número positivo'
    }

    if (!validateRequired(formData.fuel_id)) {
      newErrors.fuel_id = 'Combustível é obrigatório'
    }

    if (!validateRequired(formData.code)) {
      newErrors.code = 'Código é obrigatório'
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
        number: parseInt(formData.number),
        fuel_id: parseInt(formData.fuel_id)
      }

      if (pump) {
        await api.put(`/pumps/${pump.id}`, data)
      } else {
        await api.post('/pumps', data)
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

  const fuelOptions = fuels.map(fuel => ({
    value: fuel.id.toString(),
    label: `${fuel.name} (${fuel.unit})`
  }))

  const statusOptions = [
    { value: 'active', label: 'Ativa' },
    { value: 'maintenance', label: 'Manutenção' },
    { value: 'inactive', label: 'Inativa' }
  ]

  return (
    <form onSubmit={handleSubmit}>
      <Input
        label="Número da Bomba"
        name="number"
        type="number"
        value={formData.number}
        onChange={handleChange}
        error={errors.number}
        required
      />

      <Select
        label="Combustível"
        name="fuel_id"
        value={formData.fuel_id}
        onChange={handleChange}
        options={fuelOptions}
        error={errors.fuel_id}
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
        label="Código"
        name="code"
        value={formData.code}
        onChange={handleChange}
        error={errors.code}
        required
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

export default PumpForm

