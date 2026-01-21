import { useState, useEffect } from 'react'
import Input from '../common/Input'
import Select from '../common/Select'
import Button from '../common/Button'
import Alert from '../common/Alert'
import api from '../../services/api'
import { handleApiError } from '../../utils/errorHandler'
import { validateRequired, validatePositiveNumber } from '../../utils/validation'
import { formatCurrency } from '../../utils/validation'
import './SaleForm.css'

function SaleForm({ onSuccess, onCancel }) {
  const [formData, setFormData] = useState({
    pump_id: '',
    fuel_id: '',
    quantity: '',
    unit_price: '',
    payment_method: 'cash',
    customer_id: ''
  })
  const [pumps, setPumps] = useState([])
  const [fuels, setFuels] = useState([])
  const [customers, setCustomers] = useState([])
  const [errors, setErrors] = useState({})
  const [loading, setLoading] = useState(false)
  const [calculating, setCalculating] = useState(false)
  const [total, setTotal] = useState(0)

  useEffect(() => {
    loadData()
  }, [])

  useEffect(() => {
    calculateTotal()
  }, [formData.quantity, formData.unit_price])

  const loadData = async () => {
    try {
      const [pumpsRes, fuelsRes, customersRes] = await Promise.all([
        api.get('/pumps?status=active'),
        api.get('/fuels?status=active'),
        api.get('/customers')
      ])

      setPumps(pumpsRes.data.data || [])
      setFuels(fuelsRes.data.data || [])
      setCustomers(customersRes.data.data || [])

      // Definir primeiro combustível e bomba como padrão
      if(fuelsRes.data.data && fuelsRes.data.data.length > 0) {
        const firstFuel = fuelsRes.data.data[0]
        setFormData(prev => ({ 
          ...prev, 
          fuel_id: firstFuel.id,
          unit_price: firstFuel.price || ''
        }))
      }
      if(pumpsRes.data.data && pumpsRes.data.data.length > 0) {
        setFormData(prev => ({ ...prev, pump_id: pumpsRes.data.data[0].id }))
      }
    } catch (error) {
      console.error('Erro ao carregar dados:', error)
    }
  }

  const handleFuelChange = async (fuelId) => {
    try {
      const fuel = fuels.find(f => f.id === parseInt(fuelId))
      if (fuel) {
        // Se o combustível já tem o preço no objeto, usar diretamente
        if (fuel.price) {
          setFormData(prev => ({ ...prev, fuel_id: fuelId, unit_price: fuel.price }))
        } else {
          // Caso contrário, buscar o preço atual da API
          try {
            const priceRes = await api.get(`/fuels/${fuelId}/prices/current`)
            const currentPrice = priceRes.data.data?.price_per_liter || ''
            setFormData(prev => ({ ...prev, fuel_id: fuelId, unit_price: currentPrice }))
          } catch (priceError) {
            // Se não houver preço definido, limpar o campo
            setFormData(prev => ({ ...prev, fuel_id: fuelId, unit_price: '' }))
            console.warn('Preço não encontrado para este combustível')
          }
        }
      }
    } catch (error) {
      console.error('Erro ao carregar preço:', error)
    }
  }

  const calculateTotal = () => {
    const quantity = parseFloat(formData.quantity) || 0
    const unitPrice = parseFloat(formData.unit_price) || 0
    setTotal(quantity * unitPrice)
  }

  const validate = () => {
    const newErrors = {}

    if (!validateRequired(formData.pump_id)) {
      newErrors.pump_id = 'Bomba é obrigatória'
    }

    if (!validateRequired(formData.fuel_id)) {
      newErrors.fuel_id = 'Combustível é obrigatório'
    }

    if (!validateRequired(formData.quantity)) {
      newErrors.quantity = 'Quantidade é obrigatória'
    } else if (!validatePositiveNumber(formData.quantity)) {
      newErrors.quantity = 'Quantidade deve ser um número positivo'
    }

    if (!validateRequired(formData.unit_price)) {
      newErrors.unit_price = 'Preço unitário é obrigatório'
    } else if (!validatePositiveNumber(formData.unit_price)) {
      newErrors.unit_price = 'Preço unitário deve ser um número positivo'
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
        pump_id: parseInt(formData.pump_id),
        fuel_id: parseInt(formData.fuel_id),
        quantity: parseFloat(formData.quantity),
        unit_price: parseFloat(formData.unit_price),
        total_amount: total,
        customer_id: formData.customer_id ? parseInt(formData.customer_id) : null
      }

      await api.post('/sales', data)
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

    if (name === 'fuel_id') {
      handleFuelChange(value)
    }
  }

  const pumpOptions = pumps.map(pump => ({
    value: pump.id,
    label: `Bomba #${pump.code}`
  }))

  const fuelOptions = fuels.map(fuel => ({
    value: fuel.id,
    label: `${fuel.name}`
  }))

  const customerOptions = [
    { value: '', label: 'Cliente Avulso' },
    ...customers.map(customer => ({
      value: customer.id,
      label: `${customer.name} - ${customer.document}`
    }))
  ]

  const paymentOptions = [
    { value: 'cash', label: 'Dinheiro' },
    { value: 'credit_card', label: 'Cartão de Crédito' },
    { value: 'debit_card', label: 'Cartão de Débito' },
    { value: 'pix', label: 'PIX' },
    { value: 'credit', label: 'Crédito (Fiado)' }
  ]

  return (
    <form onSubmit={handleSubmit} className="sale-form">
      <div className="form-row">
        <Select
          label="Bomba"
          name="pump_id"
          value={formData.pump_id}
          onChange={handleChange}
          options={pumpOptions}
          error={errors.pump_id}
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
      </div>

      <div className="form-row">
        <Input
          label="Quantidade (L)"
          name="quantity"
          type="number"
          step="0.01"
          value={formData.quantity}
          onChange={handleChange}
          error={errors.quantity}
          required
        />

        <Input
          label="Preço Unitário (KZ)"
          name="unit_price"
          type="number"
          step="0.01"
          value={formData.unit_price}
          onChange={handleChange}
          error={errors.unit_price}
          required
        />
      </div>

      <div className="form-row">
        <Select
          label="Forma de Pagamento"
          name="payment_method"
          value={formData.payment_method}
          onChange={handleChange}
          options={paymentOptions}
          error={errors.payment_method}
        />

        <Select
          label="Cliente"
          name="customer_id"
          value={formData.customer_id}
          onChange={handleChange}
          options={customerOptions}
          error={errors.customer_id}
        />
      </div>

      <div className="sale-total">
        <label>Total:</label>
        <span className="total-amount">{formatCurrency(total)}</span>
      </div>

      {errors.submit && (
        <Alert type="danger" message={errors.submit} />
      )}

      <div className="form-actions">
        <Button type="button" variant="secondary" onClick={onCancel}>
          Cancelar
        </Button>
        <Button type="submit" variant="primary" disabled={loading}>
          {loading ? 'Registrando...' : 'Registrar Venda'}
        </Button>
      </div>
    </form>
  )
}

export default SaleForm

