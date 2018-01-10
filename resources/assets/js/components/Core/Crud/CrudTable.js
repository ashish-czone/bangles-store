import React, {Component} from 'react'
import ReactDOM from 'react-dom';
import {PaginatedTableWithActions} from "../Table";


export default class CrudTable extends Component{

    constructor(props){
        super(props);
        this.state = {
            data: props.data
        };
    }


    onDeleted(item, index){
        this.state.data.data.splice(index, 1);
        this.setState({data: this.state.data});
    }

    render(){
        let props = Object.assign({}, this.props, {
            addUrl:this.props.baseurl+'/add',
            editUrl:this.props.baseurl+'/edit',
            deleteUrl:this.props.baseurl+'/delete'
        });
        return <PaginatedTableWithActions {...props} data={this.state.data} onDeleted={this.onDeleted.bind(this)}>
        </PaginatedTableWithActions>
    }
}
