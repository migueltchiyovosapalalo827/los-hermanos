import { useEffect, useState } from 'react'
import Layout from '../common/Layout'
import Button from '../common/Button'
import Modal from '../common/Modal'
import Table from '../common/Table'
import Alert from '../common/Alert'
import SaleForm from './SaleForm'
import SaleReceipt from './SaleReceipt'
import SalesList from './SalesList'
import api from '../../services/api'
import { handleApiError } from '../../utils/errorHandler'
import { formatCurrency, formatDateTime } from '../../utils/validation'
import './Sales.css'

function Sales() {
  const [sales, setSales] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(null)
  const [success, setSuccess] = useState(null)
  const [showForm, setShowForm] = useState(false)
  const [showReceipt, setShowReceipt] = useState(false)
  const [selectedSale, setSelectedSale] = useState(null)
  const [filters, setFilters] = useState({
    start_date: '',
    end_date: '',
    pump_id: '',
    client_id: ''
  })

  useEffect(() => {
    loadSales()
  }, [filters])

  const loadSales = async () => {
    try {
      setLoading(true)
      const params = new URLSearchParams()
      if (filters.start_date) params.append('start_date', filters.start_date)
      if (filters.end_date) params.append('end_date', filters.end_date)
      if (filters.pump_id) params.append('pump_id', filters.pump_id)
      if (filters.client_id) params.append('client_id', filters.client_id)
      
      const response = await api.get(`/sales?${params}`)
      setSales(response.data.data || [])
      setError(null)
    } catch (err) {
      setError(handleApiError(err))
    } finally {
      setLoading(false)
    }
  }

  const handleCreate = () => {
    setShowForm(true)
  }

  const handleViewReceipt = (sale) => {
    setSelectedSale(sale)
    setShowReceipt(true)
  }

  const handleCancel = async (saleId) => {
    if (!window.confirm('Tem certeza que deseja cancelar esta venda?')) {
      return
    }

    try {
      await api.post(`/sales/${saleId}/cancel`)
      setSuccess('Venda cancelada com sucesso!')
      loadSales()
      setTimeout(() => setSuccess(null), 3000)
    } catch (err) {
      setError(handleApiError(err))
    }
  }

  const handleFormSuccess = () => {
    setShowForm(false)
    setSuccess('Venda registrada com sucesso!')
    loadSales()
    setTimeout(() => setSuccess(null), 3000)
  }

  const columns = [
    { key: 'id', label: 'ID' },
    {
      key: 'created_at',
      label: 'Data/Hora',
      render: (value) => formatDateTime(value)
    },
    { key: 'customer.name', label: 'Cliente' },
    { key: 'pump.code', label: 'Bomba' },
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
      key: 'status',
      label: 'Status',
      render: (value) => (
        <span className={`status-badge status-${value}`}>
          {value === 'completed' ? 'Concluída' : value === 'cancelled' ? 'Cancelada' : 'Pendente'}
        </span>
      )
    }
  ]

  const actions = (sale) => (
    <>
      <Button variant="outline" onClick={() => handleViewReceipt(sale)}>
        Recibo
      </Button>
    </>
  )

  return (
    <Layout>
      <div className="sales-page">
        <div className="page-header">
          <h1>Vendas</h1>
          <Button onClick={handleCreate}>Nova Venda</Button>
        </div>

        {error && <Alert type="danger" message={error} onClose={() => setError(null)} />}
        {success && <Alert type="success" message={success} onClose={() => setSuccess(null)} />}

        <SalesList
          sales={sales}
          loading={loading}
          filters={filters}
          onFiltersChange={setFilters}
          columns={columns}
          actions={actions}
        />

        <Modal
          isOpen={showForm}
          onClose={() => setShowForm(false)}
          title="Registrar Venda"
          size="large"
        >
          <SaleForm
            onSuccess={handleFormSuccess}
            onCancel={() => setShowForm(false)}
          />
        </Modal>

        <Modal
          isOpen={showReceipt}
          onClose={() => setShowReceipt(false)}
          title="Recibo de Venda"
          size="medium"
        >
          {selectedSale && <SaleReceipt sale={selectedSale} />}
        </Modal>
      </div>
    </Layout>
  )
}

export default Sales
