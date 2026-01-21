import { useEffect, useState } from 'react'
import Layout from '../common/Layout'
import Button from '../common/Button'
import Modal from '../common/Modal'
import Table from '../common/Table'
import Alert from '../common/Alert'
import FuelForm from './FuelForm'
import PriceManagement from './PriceManagement'
import StockDashboard from './StockDashboard'
import api from '../../services/api'
import { handleApiError } from '../../utils/errorHandler'
import { formatCurrency } from '../../utils/validation'
import './Fuels.css'

function Fuels() {
  const [fuels, setFuels] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(null)
  const [success, setSuccess] = useState(null)
  const [showForm, setShowForm] = useState(false)
  const [showPriceManagement, setShowPriceManagement] = useState(false)
  const [showStockDashboard, setShowStockDashboard] = useState(false)
  const [editingFuel, setEditingFuel] = useState(null)

  useEffect(() => {
    loadFuels()
  }, [])

  const loadFuels = async () => {
    try {
      setLoading(true)
      const response = await api.get('/fuels')
      setFuels(response.data.data || [])
      setError(null)
    } catch (err) {
      setError(handleApiError(err))
    } finally {
      setLoading(false)
    }
  }

  const handleCreate = () => {
    setEditingFuel(null)
    setShowForm(true)
  }

  const handleEdit = (fuel) => {
    setEditingFuel(fuel)
    setShowForm(true)
  }

  const handleDelete = async (fuelId) => {
    if (!window.confirm('Tem certeza que deseja excluir este combustível?')) {
      return
    }

    try {
      await api.delete(`/fuels/${fuelId}`)
      setSuccess('Combustível excluído com sucesso!')
      loadFuels()
      setTimeout(() => setSuccess(null), 3000)
    } catch (err) {
      setError(handleApiError(err))
    }
  }

  const handleFormClose = () => {
    setShowForm(false)
    setEditingFuel(null)
  }

  const handleFormSuccess = () => {
    setShowForm(false)
    setEditingFuel(null)
    setSuccess('Combustível salvo com sucesso!')
    loadFuels()
    setTimeout(() => setSuccess(null), 3000)
  }

  const columns = [
    { key: 'id', label: 'ID' },
    { key: 'name', label: 'Nome' },
    { key: 'code', label: 'Código' },
    {
      key: 'price',
      label: 'Preço Atual',
      render: (value) => formatCurrency(value || 0)
    },
    {
      key: 'stock',
      label: 'Estoque (L)',
      render: (value) => `${value || 0} L`
    },
    {
      key: 'min_stock_level',
      label: 'Nível Mínimo',
      render: (value) => `${value || 0} L`
    },
    {
      key: 'status',
      label: 'Status',
      render: (value) => (
        <span className={`status-badge status-${value}`}>
          {value === 'active' ? 'Ativo' : 'Inativo'}
        </span>
      )
    }
  ]

  const actions = (fuel) => (
    <>
      <Button variant="outline" onClick={() => handleEdit(fuel)}>
        Editar
      </Button>
      <Button variant="warning" onClick={() => setShowPriceManagement(true)}>
        Preços
      </Button>
      <Button variant="danger" onClick={() => handleDelete(fuel.id)}>
        Excluir
      </Button>
    </>
  )

  return (
    <Layout>
      <div className="fuels-page">
        <div className="page-header">
          <h1>Combustíveis</h1>
          <div className="header-actions">
            <Button variant="success" onClick={() => setShowStockDashboard(true)}>
              Dashboard de Estoque
            </Button>
            <Button onClick={handleCreate}>Novo Combustível</Button>
          </div>
        </div>

        {error && <Alert type="danger" message={error} onClose={() => setError(null)} />}
        {success && <Alert type="success" message={success} onClose={() => setSuccess(null)} />}

        {loading ? (
          <div className="loading">Carregando...</div>
        ) : (
          <Table
            columns={columns}
            data={fuels}
            actions={actions}
            emptyMessage="Nenhum combustível encontrado"
          />
        )}

        <Modal
          isOpen={showForm}
          onClose={handleFormClose}
          title={editingFuel ? 'Editar Combustível' : 'Novo Combustível'}
          size="medium"
        >
          <FuelForm
            fuel={editingFuel}
            onSuccess={handleFormSuccess}
            onCancel={handleFormClose}
          />
        </Modal>

        <Modal
          isOpen={showPriceManagement}
          onClose={() => setShowPriceManagement(false)}
          title="Gestão de Preços"
          size="large"
        >
          <PriceManagement fuels={fuels} onUpdate={loadFuels} />
        </Modal>

        <Modal
          isOpen={showStockDashboard}
          onClose={() => setShowStockDashboard(false)}
          title="Dashboard de Estoque"
          size="large"
        >
          <StockDashboard fuels={fuels} onStockUpdate={loadFuels} />
        </Modal>
      </div>
    </Layout>
  )
}

export default Fuels
