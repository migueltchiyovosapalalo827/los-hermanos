import { useState, useEffect } from 'react'
import Table from '../common/Table'
import api from '../../services/api'
import { formatCurrency, formatDateTime } from '../../utils/validation'

function ClientHistory({ client }) {
  const [sales, setSales] = useState([])
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    loadHistory()
  }, [client.id])

  const loadHistory = async () => {
    try {
      setLoading(true)
      const response = await api.get(`/customers/${client.id}/history`)
      setSales(response.data.data || [])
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
      label: 'Data/Hora',
      render: (value) => formatDateTime(value)
    },
    { key: 'fuel.name', label: 'Combustível' },
    {
      key: 'quantity_liters',
      label: 'Quantidade (L)',
      render: (value) => `${value || 0} L`
    },
    {
      key: 'total_amount',
      label: 'Total',
      render: (value) => formatCurrency(value || 0)
    },
    {
      key: 'payment_method',
      label: 'Pagamento',
      render: (value) => {
        const methods = {
          cash: 'Dinheiro',
          credit_card: 'Cartão de Crédito',
          debit_card: 'Cartão de Débito',
          pix: 'PIX',
          credit: 'Crédito'
        }
        return methods[value] || value
      }
    }
  ]

  const total = sales.reduce((sum, sale) => sum + (parseFloat(sale.total_amount) || 0), 0)

  return (
    <div style={{ padding: '1rem 0' }}>
      <div style={{ marginBottom: '1.5rem', padding: '1rem', background: '#f9f9f9', borderRadius: '8px' }}>
        <h4>{client.name}</h4>
        <p>Total de compras: {formatCurrency(total)}</p>
        <p>Número de vendas: {sales.length}</p>
      </div>

      {loading ? (
        <div>Carregando...</div>
      ) : (
        <Table
          columns={columns}
          data={sales}
          emptyMessage="Nenhuma venda encontrada"
        />
      )}
    </div>
  )
}

export default ClientHistory

