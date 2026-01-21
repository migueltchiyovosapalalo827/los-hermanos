import { useState, useEffect } from 'react'
import Table from '../common/Table'
import api from '../../services/api'
import { formatCurrency, formatDateTime } from '../../utils/validation'

function SupplierHistory({ supplier }) {
  const [purchases, setPurchases] = useState([])
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    loadHistory()
  }, [supplier.id])

  const loadHistory = async () => {
    try {
      setLoading(true)
      const response = await api.get(`/suppliers/${supplier.id}/purchases`)
      setPurchases(response.data.data || [])
    } catch (error) {
      console.error('Erro ao carregar histórico:', error)
    } finally {
      setLoading(false)
    }
  }

  const columns = [
    { key: 'id', label: 'ID' },
    {
      key: 'created_at',
      label: 'Data',
      render: (value) => formatDateTime(value)
    },
    { key: 'fuel_name', label: 'Combustível' },
    {
      key: 'quantity',
      label: 'Quantidade (L)',
      render: (value) => `${value || 0} L`
    },
    {
      key: 'unit_price',
      label: 'Preço Unit.',
      render: (value) => formatCurrency(value || 0)
    },
    {
      key: 'total_amount',
      label: 'Total',
      render: (value) => formatCurrency(value || 0)
    }
  ]

  const total = purchases.reduce((sum, purchase) => sum + (parseFloat(purchase.total_amount) || 0), 0)

  return (
    <div style={{ padding: '1rem 0' }}>
      <div style={{ marginBottom: '1.5rem', padding: '1rem', background: '#f9f9f9', borderRadius: '8px' }}>
        <h4>{supplier.name}</h4>
        <p>Total de compras: {formatCurrency(total)}</p>
        <p>Número de compras: {purchases.length}</p>
      </div>

      {loading ? (
        <div>Carregando...</div>
      ) : (
        <Table
          columns={columns}
          data={purchases}
          emptyMessage="Nenhuma compra encontrada"
        />
      )}
    </div>
  )
}

export default SupplierHistory

