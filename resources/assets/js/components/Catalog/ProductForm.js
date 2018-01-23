import React, {Component} from 'react'
import ReactDOM from 'react-dom';
import {Form,InputRow, ButtonRow, FilesList} from '../Core/Form'
import {PanelGroup, Panel, DropdownButton, InputGroup, MenuItem,FormControl} from 'react-bootstrap'
import AddRemoveRows from '../Core/AddRemoveRows'


export default class ProductForm extends Component{


    onSubmit(response){
        console.log(response);
    }

    render(){
        let model = this.props.model || {variants:[]};

        return <Form {...this.props} onSubmit={this.onSubmit.bind(this)}>
            <input type="hidden" name="_token" value={this.props.token}/>
            <div className="row">
            <div className="col-md-8">
                <Panel>
                    <InputRow type="text" name="title" model={model} label="Title"/>
                    <InputRow type="text" name="sku" model={model} label="SKU (Stock Keeping Unit)"/>
                    <InputRow type="editor" name="description" model={model}/>
                    <InputRow type="text" name="product_type" model={model} label="Type (optional)"/>
                    <InputRow type="text" name="vendor" model={model} label="Vendor (optional)"/>
                </Panel>
                <Panel>
                    <InputRow type="file" name={(idx) => `images[${idx}][file]`} multiple/>
                    <FilesList files={model.images} deleteUrl={this.props.imagedeleteurl}/>
                </Panel>
                <Panel>
                    <div className="row">
                        <div className="col-md-6">
                        <InputRow addon="Rs." type="text" name="price" model={model}/>
                        </div>
                        <div className="col-md-6">
                        <InputRow addon="Rs." type="text" name="compare_at_price" model={model}/>
                        </div>
                        <div className="col-md-6">
                        <InputRow type="checkbox" name="taxable" label="Is Taxable?" model={model}/>
                        </div>
                    </div>
                </Panel>
                <Panel>
                    <h3>Shipping</h3>
                    <InputRow type="checkbox" name="requires_shipping" label="Requires Shipping?" model={model}/>
                    <div className="row">
                    <InputRow className="col-md-4" type="text" name="weight" model={model} label="Weight" addonAfter={
                        <FormControl componentClass="select" bsClass="no-border no-background" name="weight_unit" placeholder="0.00">
                            <option value="kg">kg</option>
                            <option value="g">g</option>
                            <option value="oz">oz</option>
                            <option value="lb">lb</option>
                        </FormControl>
                    }/>
                    </div>
                </Panel>
                <Panel>
                    <h3>Add Variants</h3>
                    <AddRemoveRows items={model.variants}>
                        {(idx) => {
                            return <div className="row">
                                <div className="col-md-3">
                                    <InputRow type="text" name={"variants["+idx+"][id]"} model={model} noLabel/>
                                    <InputRow type="text" name={"variants["+idx+"][color]"} model={model} placeholder="Color" noLabel/>
                                </div>
                                <div className="col-md-3">
                                    <InputRow type="text" name={"variants["+idx+"][size]"} model={model} placeholder="Size" noLabel/>
                                </div>
                                <div className="col-md-3">
                                    <InputRow addon="Rs." type="text" name={"variants["+idx+"][price]"} model={model} placeholder="Price" noLabel/>
                                </div>
                                <div className="col-md-3">
                                    <InputRow type="text" name={"variants["+idx+"][sku]"} model={model} placeholder="SKU" noLabel/>
                                </div>
                            </div>
                        }}
                    </AddRemoveRows>
                </Panel>
            </div>
            <div className="col-md-4">

                <Panel>
                    <InputRow type="checkbox" name={(idx) => `categoriesRef[${idx}][product_category_id]`} enumNames={this.props.categories.enumNames} options={this.props.categories.enum} model={model}/>
                </Panel>
            </div>
            </div>
            <ButtonRow/>
        </Form>
    }
}
