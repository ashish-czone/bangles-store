import React, {Component} from 'react'
import Pagination from './Pagination'
import {Panel, ListGroup} from 'react-bootstrap'
import {ButtonRow} from "./Form";
import {FormGroup,ControlLabel,FormControl,HelpBlock, Button} from 'react-bootstrap'
import Spinner from './Spinner'
import FlashMessage from './FlashMessage'

class Table extends Component{

    render(){
        return <table className="table table-striped table-responsive">
            <Table.Head {...this.props}/>
            <Table.Body {...this.props}/>
        </table>
    }
}

class Head extends Component{
    render(){
        return <thead>
            <tr>
                {this.props.headings.map((heading, index) => {
                    return <th key={index}>{heading}</th>
                })}
                {this.props.actions && <th>&nbsp;</th>}
            </tr>
        </thead>
    }
}

class Body extends Component{
    render(){
        return <tbody>
        {this.props.data && this.props.data.data.map((item, index) => {
            return <tr key={index}>
                {this.props.headings.map((column, i) => {
                    return <td key={index+i}>{item[column]}</td>
                })}
                {this.props.actions &&
                    <td>
                        {this.props.actions.map((func, index) => {
                            return func(item, index);
                        })}
                    </td>
                }
            </tr>
        })}

        </tbody>
    }
}

Table.Head = Head;
Table.Body = Body;

class PaginatedTable extends Component{
    render(){
        return <Panel header={
            <Pagination params={this.props.data}/>
        } footer={
            <Pagination params={this.props.data}/>
        }>

            <Table {...this.props}>
            </Table>
        </Panel>

    }
}

class PaginatedTableWithActions extends Component{

    constructor(){
        super()
        this.state = {
            deleting: false
        };
    }

    onDeleteClicked(item, index, e){
        e.preventDefault();
        this.setState({deleting: item.id});

        axios.post(this.props.deleteUrl+"/"+item.id, {})
            .then( (response) => {
                this.setState({loading: false});
                FlashMessage.showSuccess("Record has been deleted");
                this.props.onDeleted && this.props.onDeleted(item, index);
            })
            .catch( (error) => {
                if(error.response.status === 422){
                    this.setState({errors: error.response.data.errors});
                }
                this.setState({deleting: false});
            });
    }

    render(){
        return <Panel header={
            <div><Pagination params={this.props.data}/>
                <div className="clearfix"><Button className="btn-primary pull-right" onClick={() => {window.location.href=this.props.addUrl}}>Add Record</Button></div>
            </div>
        } footer={
            <Pagination params={this.props.data}/>
        }>

            <Table {...this.props} actions={[
                (item, index) => {
                    return <Button key={index} className="btn-primary" onClick={() => window.location.href=this.props.editUrl+'/'+item.id}>Edit</Button>
                },
                (item, index) => {
                    return <Button key={index} className="btn-primary" onClick={this.onDeleteClicked.bind(this, item, index)}>Delete{this.props.deleting === item.id && <Spinner/>}</Button>
                }
            ]}>
            </Table>
        </Panel>

    }
}
export  {Table, PaginatedTable, PaginatedTableWithActions};