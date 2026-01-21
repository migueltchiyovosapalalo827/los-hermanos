import { useState, useEffect } from 'react'
import Input from '../common/Input'
import Select from '../common/Select'
import Button from '../common/Button'
import api from '../../services/api'
import { handleApiError } from '../../utils/errorHandler'
import { validateRequired, validatePositiveNumber } from '../../utils/validation'

function AddStockForm({ fuel, onSuccess, onCancel }) {
  const [formData, setFormData] = useState({
    supplier_id: '',
    quantity_liters: '',
    price_per_liter: '',
    minimum_level: fuel.min_stock_level || 0,
    notes: ''
  })
  const [suppliers, setSuppliers] = useState([])
  const [errors, setErrors] = useState({})
  const [loading, setLoading] = useState(false)
  const [loadingSuppliers, setLoadingSuppliers] = useState(true)

  useEffect(() => {
    loadSuppliers()
  }, [])

  const loadSuppliers = async () => {
    try {
      setLoadingSuppliers(true)
      const response = await api.get('/suppliers')
      setSuppliers(response.data.data || [])
      // Selecionar o primeiro fornecedor por padrão se existir
      if (response.data.data && response.data.data.length > 0) {
        setFormData(prev => ({ ...prev, supplier_id: response.data.data[0].id.toString() }))
      }
    } catch (err) {
      setErrors({ submit: 'Erro ao carregar fornecedores' })
    } finally {
      setLoadingSuppliers(false)
    }
  }

  const validate = () => {
    const newErrors = {}

    if (!validateRequired(formData.supplier_id)) {
      newErrors.supplier_id = 'Fornecedor é obrigatório'
    }

    if (!validateRequired(formData.quantity_liters)) {
      newErrors.quantity_liters = 'Quantidade é obrigatória'
    } else if (!validatePositiveNumber(formData.quantity_liters)) {
      newErrors.quantity_liters = 'Quantidade deve ser um número positivo'
    }

    if (!validateRequired(formData.price_per_liter)) {
      newErrors.price_per_liter = 'Preço por litro é obrigatório'
    } else if (!validatePositiveNumber(formData.price_per_liter)) {
      newErrors.price_per_liter = 'Preço deve ser um número positivo'
    }

    if (!validateRequired(formData.minimum_level)) {
      newErrors.minimum_level = 'Nível mínimo é obrigatório'
    } else if (!validatePositiveNumber(formData.minimum_level)) {
      newErrors.minimum_level = 'Nível mínimo deve ser um número positivo'
    }

    setErrors(newErrors)
    return Object.keys(newErrors).length === 0
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    
    if (!validate()) return

    try {
      setLoading(true)
      
      // Criar uma compra para adicionar estoque
      const purchaseData = {
        supplier_id: parseInt(formData.supplier_id),
        fuel_id: fuel.id,
        quantity_liters: parseFloat(formData.quantity_liters),
        price_per_liter: parseFloat(formData.price_per_liter),
        minimum_level: parseFloat(formData.minimum_level),
        received_at: new Date().toISOString().split('T')[0],
        notes: formData.notes || 'Entrada manual de estoque'
      }

      await api.post('/purchases', purchaseData)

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

  const supplierOptions = suppliers.length > 0 
    ? suppliers.map(supplier => ({
        value: supplier.id.toString(),
        label: supplier.name
      }))
    : [{ value: '', label: 'Nenhum fornecedor disponível' }]

  return (
    <form onSubmit={handleSubmit}>
      <div style={{ marginBottom: '1rem', padding: '1rem', backgroundColor: '#f5f5f5', borderRadius: '4px' }}>
        <p><strong>Combustível:</strong> {fuel.name}</p>
        <p><strong>Estoque Atual:</strong> {fuel.stock || fuel.stock_quantity || 0} L</p>
        <p><strong>Nível Mínimo:</strong> {fuel.min_stock_level || 0} L</p>
      </div>

      {loadingSuppliers ? (
        <p>Carregando fornecedores...</p>
      ) : suppliers.length === 0 ? (
        <div style={{ padding: '1rem', backgroundColor: '#fff3cd', borderRadius: '4px', marginBottom: '1rem' }}>
          <p style={{ margin: 0, color: '#856404' }}>
            Atenção: Nenhum fornecedor cadastrado. Por favor, cadastre um fornecedor antes de adicionar estoque.
          </p>
        </div>
      ) : (
        <Select
          label="Fornecedor"
          name="supplier_id"
          value={formData.supplier_id}
          onChange={handleChange}
          options={supplierOptions}
          error={errors.supplier_id}
          required
        />
      )}

      <Input
        label="Quantidade a Adicionar (Litros)"
        name="quantity_liters"
        type="number"
        step="0.01"
        min="0.01"
        value={formData.quantity_liters}
        onChange={handleChange}
        error={errors.quantity_liters}
        required
        placeholder="Ex: 1000.00"
      />

      <Input
        label="Preço por Litro"
        name="price_per_liter"
        type="number"
        step="0.01"
        min="0.01"
        value={formData.price_per_liter}
        onChange={handleChange}
        error={errors.price_per_liter}
        required
        placeholder="Ex: 2.50"
      />

      <Input
        label="Nível Mínimo"
        name="minimum_level"
        type="number"
        step="0.01"
        min="0.01"
        value={formData.minimum_level}
        onChange={handleChange}
        error={errors.minimum_level}
        required
        placeholder="Ex: 1000.00"
      />

      <Input
        label="Observações (Opcional)"
        name="notes"
        type="text"
        value={formData.notes}
        onChange={handleChange}
        error={errors.notes}
        placeholder="Ex: Entrada manual de estoque"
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
        <Button type="submit" variant="primary" disabled={loading || suppliers.length === 0}>
          {loading ? 'Adicionando...' : 'Adicionar Estoque'}
        </Button>
      </div>
    </form>
  )
}

export default AddStockForm

