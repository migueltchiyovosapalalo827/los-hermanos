import { useEffect, useState } from 'react'
import Layout from '../common/Layout'
import Button from '../common/Button'
import Modal from '../common/Modal'
import Table from '../common/Table'
import Alert from '../common/Alert'
import SupplierForm from './SupplierForm'
import SupplierHistory from './SupplierHistory'
import api from '../../services/api'
import { handleApiError } from '../../utils/errorHandler'
import { formatCNPJ } from '../../utils/validation'
import './Suppliers.css'

function Suppliers() {
  const [suppliers, setSuppliers] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(null)
  const [success, setSuccess] = useState(null)
  const [showForm, setShowForm] = useState(false)
  const [showHistory, setShowHistory] = useState(false)
  const [selectedSupplier, setSelectedSupplier] = useState(null)
  const [editingSupplier, setEditingSupplier] = useState(null)

  useEffect(() => {
    loadSuppliers()
  }, [])

  const loadSuppliers = async () => {
    try {
      setLoading(true)
      const response = await api.get('/suppliers')
      setSuppliers(response.data.data || [])
      setError(null)
    } catch (err) {
      setError(handleApiError(err))
    } finally {
      setLoading(false)
    }
  }

  const handleCreate = () => {
    setEditingSupplier(null)
    setShowForm(true)
  }

  const handleEdit = (supplier) => {
    setEditingSupplier(supplier)
    setShowForm(true)
  }

  const handleDelete = async (supplierId) => {
    if (!window.confirm('Tem certeza que deseja excluir este fornecedor?')) {
      return
    }

    try {
      await api.delete(`/suppliers/${supplierId}`)
      setSuccess('Fornecedor excluído com sucesso!')
      loadSuppliers()
      setTimeout(() => setSuccess(null), 3000)
    } catch (err) {
      setError(handleApiError(err))
    }
  }

  const handleViewHistory = (supplier) => {
    setSelectedSupplier(supplier)
    setShowHistory(true)
  }

  const handleFormClose = () => {
    setShowForm(false)
    setEditingSupplier(null)
  }

  const handleFormSuccess = () => {
    setShowForm(false)
    setEditingSupplier(null)
    setSuccess('Fornecedor salvo com sucesso!')
    loadSuppliers()
    setTimeout(() => setSuccess(null), 3000)
  }

  const columns = [
    { key: 'id', label: 'ID' },
    { key: 'name', label: 'Nome' },
    {
      key: 'nif',
      label: 'NIF',
    },
    { key: 'email', label: 'Email' },
    { key: 'phone', label: 'Telefone' }
  ]

  const actions = (supplier) => (
    <>
      <Button variant="outline" onClick={() => handleViewHistory(supplier)}>
        Histórico
      </Button>
      <Button variant="primary" onClick={() => handleEdit(supplier)}>
        Editar
      </Button>
      <Button variant="danger" onClick={() => handleDelete(supplier.id)}>
        Excluir
      </Button>
    </>
  )

  return (
    <Layout>
      <div className="suppliers-page">
        <div className="page-header">
          <h1>Fornecedores</h1>
          <Button onClick={handleCreate}>Novo Fornecedor</Button>
        </div>

        {error && <Alert type="danger" message={error} onClose={() => setError(null)} />}
        {success && <Alert type="success" message={success} onClose={() => setSuccess(null)} />}

        {loading ? (
          <div className="loading">Carregando...</div>
        ) : (
          <Table
            columns={columns}
            data={suppliers}
            actions={actions}
            emptyMessage="Nenhum fornecedor encontrado"
          />
        )}

        <Modal
          isOpen={showForm}
          onClose={handleFormClose}
          title={editingSupplier ? 'Editar Fornecedor' : 'Novo Fornecedor'}
          size="medium"
        >
          <SupplierForm
            supplier={editingSupplier}
            onSuccess={handleFormSuccess}
            onCancel={handleFormClose}
          />
        </Modal>

        <Modal
          isOpen={showHistory}
          onClose={() => setShowHistory(false)}
          title="Histórico de Compras"
          size="large"
        >
          {selectedSupplier && <SupplierHistory supplier={selectedSupplier} />}
        </Modal>
      </div>
    </Layout>
  )
}

export default Suppliers

